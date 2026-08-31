<?php

$pageTitle = 'Counseling Session';
require_once __DIR__ . '/../includes/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];
$session = [
    'student_id' => '',
    'session_date' => date('Y-m-d'),
    'session_type' => 'Academic',
    'concern' => '',
    'action_taken' => '',
    'status' => 'Open',
];

$students = db()->query('SELECT id, student_number, first_name, last_name FROM students ORDER BY last_name')->fetchAll();

if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = db()->prepare('SELECT * FROM counseling_sessions WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        header('Location: sessions.php');
        exit;
    }
    $session = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($session) as $field) {
        $session[$field] = trim($_POST[$field] ?? '');
    }

    if ((int) $session['student_id'] <= 0) {
        $errors[] = 'Please select a student.';
    }
    if ($session['session_date'] === '') {
        $errors[] = 'Session date is required.';
    }
    if ($session['concern'] === '') {
        $errors[] = 'Concern is required.';
    }

    if (!$errors) {
        $values = [
            (int) $session['student_id'],
            $session['session_date'],
            $session['session_type'],
            $session['concern'],
            $session['action_taken'],
            $session['status'],
        ];

        if ($id > 0) {
            $values[] = $id;
            $stmt = db()->prepare(
                'UPDATE counseling_sessions SET student_id = ?, session_date = ?, session_type = ?,
                 concern = ?, action_taken = ?, status = ? WHERE id = ?'
            );
        } else {
            $values[] = (int) $user['id'];
            $stmt = db()->prepare(
                'INSERT INTO counseling_sessions (student_id, session_date, session_type, concern,
                 action_taken, status, counselor_id) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
        }

        $stmt->execute($values);
        header('Location: sessions.php');
        exit;
    }
}
?>
<div class="page-head">
    <h1><?= $id > 0 ? 'Edit Session' : 'Log Counseling Session' ?></h1>
    <a class="btn btn-ghost" href="sessions.php">Back to list</a>
</div>

<?php foreach ($errors as $error): ?>
    <p class="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<?php if (!$students): ?>
    <p class="alert">Add a student record first before logging a session.</p>
<?php endif; ?>

<form class="panel form-grid" method="post">
    <label>Student
        <select name="student_id" required>
            <option value="">— Select student —</option>
            <?php foreach ($students as $s): ?>
                <option value="<?= (int) $s['id'] ?>" <?= (int) $session['student_id'] === (int) $s['id'] ? 'selected' : '' ?>>
                    <?= e($s['last_name'] . ', ' . $s['first_name'] . ' (' . $s['student_number'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Session Date <input type="date" name="session_date" value="<?= e($session['session_date']) ?>" required></label>
    <label>Session Type
        <select name="session_type">
            <?php foreach (['Academic', 'Behavioral', 'Career', 'Personal', 'Referral'] as $type): ?>
                <option value="<?= $type ?>" <?= $session['session_type'] === $type ? 'selected' : '' ?>><?= $type ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Status
        <select name="status">
            <?php foreach (['Open', 'Ongoing', 'Resolved'] as $option): ?>
                <option value="<?= $option ?>" <?= $session['status'] === $option ? 'selected' : '' ?>><?= $option ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="full">Concern <textarea name="concern" rows="3" required><?= e($session['concern']) ?></textarea></label>
    <label class="full">Action Taken <textarea name="action_taken" rows="3"><?= e($session['action_taken']) ?></textarea></label>
    <div class="full">
        <button class="btn btn-primary" type="submit">Save Session</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
