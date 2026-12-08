<?php

declare(strict_types=1);

$dbFile = __DIR__ . '/students.sqlite';

try {
    $db = new PDO('sqlite:' . $dbFile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA journal_mode = WAL');

    $db->exec("
        CREATE TABLE IF NOT EXISTS students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            grade INTEGER NOT NULL,
            height REAL,
            weight REAL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");
} catch (Throwable $e) {
    http_response_code(500);
    exit('Database connection failed.');
}

header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        http_response_code(400);
        exit(json_encode(['error' => 'Invalid data']));
    }

    $action = $data['action'] ?? '';

    try {
        if ($action === 'add') {
            $grade = (int)($data['grade'] ?? 0);
            $height = $data['height'] ?? null;
            $weight = $data['weight'] ?? null;

            if (!in_array($grade, [7, 8, 9], true)) {
                throw new InvalidArgumentException('Invalid grade');
            }

            $height = $height === null || $height === '' ? null : (float)$height;
            $weight = $weight === null || $weight === '' ? null : (float)$weight;

            if ($height !== null && ($height <= 0 || $height > 250)) {
                throw new InvalidArgumentException('Invalid height');
            }

            if ($weight !== null && ($weight <= 0 || $weight > 300)) {
                throw new InvalidArgumentException('Invalid weight');
            }

            if ($height === null && $weight === null) {
                throw new InvalidArgumentException('Enter height or weight');
            }

            $stmt = $db->prepare("
                INSERT INTO students (grade, height, weight)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$grade, $height, $weight]);

            echo json_encode(['success' => true, 'id' => (int)$db->lastInsertId()]);
            exit;
        }

        if ($action === 'delete') {
            $stmt = $db->prepare('DELETE FROM students WHERE id = ?');
            $stmt->execute([(int)($data['id'] ?? 0)]);

            echo json_encode(['success' => true]);
            exit;
        }

        if ($action === 'edit') {
            $id = (int)($data['id'] ?? 0);
            $grade = (int)($data['grade'] ?? 0);
            $height = $data['height'] ?? null;
            $weight = $data['weight'] ?? null;

            if (!in_array($grade, [7, 8, 9], true)) {
                throw new InvalidArgumentException('Invalid grade');
            }

            $height = $height === null || $height === '' ? null : (float)$height;
            $weight = $weight === null || $weight === '' ? null : (float)$weight;

            if (($height !== null && ($height <= 0 || $height > 250)) ||
                ($weight !== null && ($weight <= 0 || $weight > 300)) ||
                ($height === null && $weight === null)
            ) {
                throw new InvalidArgumentException('Invalid values');
            }

            $stmt = $db->prepare("
                UPDATE students
                SET grade = ?, height = ?, weight = ?
                WHERE id = ?
            ");
            $stmt->execute([$grade, $height, $weight, $id]);

            echo json_encode(['success' => true]);
            exit;
        }

        if ($action === 'list') {
            $stmt = $db->query('SELECT * FROM students ORDER BY id ASC');
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            exit;
        }

        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
        exit;
    } catch (InvalidArgumentException $e) {
        http_response_code(422);
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Server error']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>محاسبه BMI دانش‌آموزان</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="container">
        <header>
            <h1>محاسبه BMI دانش‌آموزان</h1>
            <p>سامانه ثبت قد و وزن دانش‌آموزان</p>
        </header>

        <section class="panel">
            <h2>ثبت اطلاعات</h2>

            <div class="grade">
                <label for="grade">پایه تحصیلی</label>
                <select id="grade">
                    <option value="7">هفتم</option>
                    <option value="8">هشتم</option>
                    <option value="9">نهم</option>
                </select>
            </div>

            <div class="student-form">
                <div class="field">
                    <label for="height">قد (سانتی‌متر)</label>
                    <input id="height" type="number" min="1" placeholder="مثلاً ۱۵۰">
                </div>

                <div class="field">
                    <label for="weight">وزن (کیلوگرم)</label>
                    <input id="weight" type="number" min="0.1" step="0.1" placeholder="مثلاً ۴۵">
                </div>
            </div>

            <p id="studentNumber">آماده ثبت اطلاعات</p>
            <button id="addBtn">ثبت اطلاعات</button>
            <p id="message"></p>
        </section>

        <section class="panel">
            <div class="table-header">
                <h2>نتایج ثبت‌شده</h2>
                <span id="count">۰ دانش‌آموز</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>شماره</th>
                            <th>پایه</th>
                            <th>قد</th>
                            <th>وزن</th>
                            <th>BMI</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody id="results">
                        <tr>
                            <td colspan="6">در حال دریافت اطلاعات...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="script.js"></script>
</body>

</html>
