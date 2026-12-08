# School BMI Checker

A simple web-based BMI calculator for school students in grades 7, 8, and 9.

**[فارسی](README.fa.md) | English**

## Features

- Register students from grades 7, 8, and 9
- Enter height and weight independently
- Automatically assign student numbers
- Automatically calculate BMI when both values are available
- View all registered students
- Edit and delete student records
- Store student data using SQLite

## Technologies

- PHP
- HTML5
- CSS3
- JavaScript
- SQLite

## Installation

### Requirements

- PHP 8.0 or later
- PDO SQLite extension enabled
- A web server (Apache, Nginx, or PHP built-in server)

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/MortezaHekmatkhah/sch-bmi-checker.git
   ```

2. Navigate to the project directory:

   ```bash
   cd sch-bmi-checker
   ```

3. Start your PHP server:

   ```bash
   php -S localhost:8000
   ```

4. Open the following address in your browser:

   ```text
   http://localhost:8000
   ```

The SQLite database is created automatically when the application starts.

## Project Structure

```text
sch-bmi-checker/
├── index.php
├── style.css
├── script.js
├── students.sqlite
├── README.md
├── README.fa.md
└── .gitignore
```

## Database

The project uses SQLite to store student records.

The database includes:

- Student number
- Grade
- Height
- Weight
- Registration date

The `students.sqlite` file is generated automatically and should not be committed to a public repository.

## Privacy and Data Protection

Student information is private and should only be accessible to authorized school staff.

Do not upload real student records or database files to public repositories.

## BMI Disclaimer

BMI is calculated using height and weight. However, BMI alone is not sufficient to determine the weight status of children and adolescents. Proper interpretation requires age- and sex-specific growth references.

## License

This project is licensed under the [MIT License](LICENSE).

## Developer

Developed by [Morteza Hekmatkhah](https://hekmatkhah.ir).
