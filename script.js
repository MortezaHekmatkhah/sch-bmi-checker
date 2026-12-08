const $ = (id) => document.getElementById(id);

let students = [];

async function api(action, data = {}) {
  const response = await fetch("index.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ action, ...data }),
  });

  const result = await response.json();

  if (!response.ok) {
    throw new Error(result.error || "خطا در ارتباط با سرور");
  }

  return result;
}

function calculateBMI(student) {
  if (!student.height || !student.weight) return "ناقص";

  return (student.weight / (student.height / 100) ** 2).toFixed(2);
}

function render() {
  $("count").textContent = `${students.length} دانش‌آموز`;

  $("results").innerHTML = students.length
    ? students
        .map(
          (s) => `
            <tr>
                <td>${s.id}</td>
                <td>${s.grade}</td>
                <td>${s.height ?? "—"}</td>
                <td>${s.weight ?? "—"}</td>
                <td>${calculateBMI(s)}</td>
                <td>
                    <button class="edit" onclick="editStudent(${s.id})">ویرایش</button>
                    <button class="delete" onclick="deleteStudent(${s.id})">حذف</button>
                </td>
            </tr>
        `,
        )
        .join("")
    : '<tr><td colspan="6">هنوز اطلاعاتی ثبت نشده است.</td></tr>';

  $("studentNumber").textContent = `دانش‌آموز شماره ${students.length + 1}`;
}

async function loadStudents() {
  try {
    students = await api("list");
    render();
    $("message").textContent = "";
  } catch (error) {
    $("message").textContent = error.message;
  }
}

async function addStudent() {
  const height = $("height").value.trim();
  const weight = $("weight").value.trim();

  if (!height && !weight) {
    $("message").textContent = "حداقل قد یا وزن را وارد کنید.";
    return;
  }

  try {
    $("addBtn").disabled = true;

    await api("add", {
      grade: Number($("grade").value),
      height: height || null,
      weight: weight || null,
    });

    $("height").value = "";
    $("weight").value = "";
    $("message").textContent = "اطلاعات با موفقیت ذخیره شد.";

    await loadStudents();
    $("height").focus();
  } catch (error) {
    $("message").textContent = error.message;
  } finally {
    $("addBtn").disabled = false;
  }
}

async function deleteStudent(id) {
  if (!confirm("این اطلاعات حذف شود؟")) return;

  try {
    await api("delete", { id });
    await loadStudents();
  } catch (error) {
    $("message").textContent = error.message;
  }
}

async function editStudent(id) {
  const student = students.find((s) => Number(s.id) === id);
  if (!student) return;

  const grade = prompt("پایه تحصیلی (۷، ۸ یا ۹):", student.grade);
  if (grade === null) return;

  const height = prompt("قد (سانتی‌متر):", student.height ?? "");
  if (height === null) return;

  const weight = prompt("وزن (کیلوگرم):", student.weight ?? "");
  if (weight === null) return;

  try {
    await api("edit", {
      id,
      grade: Number(grade),
      height: height || null,
      weight: weight || null,
    });

    await loadStudents();
    $("message").textContent = "اطلاعات ویرایش شد.";
  } catch (error) {
    $("message").textContent = error.message;
  }
}

$("addBtn").addEventListener("click", addStudent);

$("height").addEventListener("keydown", (e) => {
  if (e.key === "Enter") $("weight").focus();
});

$("weight").addEventListener("keydown", (e) => {
  if (e.key === "Enter") addStudent();
});

loadStudents();
