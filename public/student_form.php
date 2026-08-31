<?php

$pageTitle = 'Student';
require_once __DIR__ . '/../includes/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];
$student = [
    'student_number' => '',
    'first_name' => '',
    'last_name' => '',
    'grade_level' => '',
    'section' => '',
    'gender' => 'Other',
    'birth_date' => '',
    'guardian_name' => '',
    'contact_number' => '',
    'address' => '',
];

if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = db()->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        header('Location: students.php');
        exit;
    }
    $student = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($student) as $field) {
        $student[$field] = trim($_POST[$field] ?? '');
    }

    foreach (['student_number', 'first_name', 'last_name', 'grade_level', 'section'] as $required) {
        if ($student[$required] === '') {
            $errors[] = ucwords(str_replace('_', ' ', $required)) . ' is required.';
        }
    }

    if (!$errors) {
        $values = [
            $student['student_number'],
            $student['first_name'],
            $student['last_name'],
            $student['grade_level'],
            $student['section'],
            $student['gender'],
            $student['birth_date'] !== '' ? $student['birth_date'] : null,
            $student['guardian_name'],
            $student['contact_number'],
            $student['address'],
        ];

        try {
            if ($id > 0) {
                $values[] = $id;
                $stmt = db()->prepare(
                    'UPDATE students SET student_number = ?, first_name = ?, last_name = ?, grade_level = ?,
                     section = ?, gender = ?, birth_date = ?, guardian_name = ?, contact_number = ?, address = ?
                     WHERE id = ?'
                );
            } else {
                $stmt = db()->prepare(
                    'INSERT INTO students (student_number, first_name, last_name, grade_level, section, gender,
                     birth_date, guardian_name, contact_number, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
            }
            $stmt->execute($values);
            header('Location: students.php');
            exit;
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000'
                ? 'That student number is already in use.'
                : 'Could not save the student record.';
        }
    }
}
?>
<div class="page-head">
    <h1><?= $id > 0 ? 'Edit Student' : 'Add Student' ?></h1>
    <a class="btn btn-ghost" href="students.php">Back to list</a>
</div>

<?php foreach ($errors as $error): ?>
    <p class="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<form class="panel form-grid" method="post">
    <label>Student Number <input type="text" name="student_number" value="<?= e($student['student_number']) ?>" required></label>
    <label>Grade Level <input type="text" name="grade_level" value="<?= e($student['grade_level']) ?>" required></label>
    <label>First Name <input type="text" name="first_name" value="<?= e($student['first_name']) ?>" required></label>
    <label>Last Name <input type="text" name="last_name" value="<?= e($student['last_name']) ?>" required></label>
    <label>Section <input type="text" name="section" value="<?= e($student['section']) ?>" required></label>
    <label>Gender
        <select name="gender">
            <?php foreach (['Male', 'Female', 'Other'] as $option): ?>
                <option value="<?= $option ?>" <?= $student['gender'] === $option ? 'selected' : '' ?>><?= $option ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Birth Date <input type="date" name="birth_date" value="<?= e($student['birth_date']) ?>"></label>
    <label>Guardian Name <input type="text" name="guardian_name" value="<?= e($student['guardian_name']) ?>"></label>
    <label>Contact Number <input type="text" name="contact_number" value="<?= e($student['contact_number']) ?>"></label>
    <label class="full">Address <input type="text" name="address" value="<?= e($student['address']) ?>"></label>
    <div class="full">
        <button class="btn btn-primary" type="submit">Save Student</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
