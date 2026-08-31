<?php

require_once __DIR__ . '/../includes/modules.php';

$slug = $_GET['m'] ?? '';
$module = module_config($slug);

if ($module === null || isset($module['page'])) {
    header('Location: ' . ($module['page'] ?? 'index.php'));
    exit;
}

$pageTitle = $module['label'];
require_once __DIR__ . '/../includes/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];
$record = [
    'student_id' => '',
    'service_date' => date('Y-m-d'),
    'title' => '',
    'details' => '',
    'status' => 'Open',
];

$students = db()->query('SELECT id, student_number, first_name, last_name FROM students ORDER BY last_name')->fetchAll();
$listUrl = 'module.php?m=' . urlencode($slug);

if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = db()->prepare('SELECT * FROM service_records WHERE id = ? AND module = ?');
    $stmt->execute([$id, $slug]);
    $found = $stmt->fetch();
    if (!$found) {
        header('Location: ' . $listUrl);
        exit;
    }
    $record = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($record) as $field) {
        $record[$field] = trim($_POST[$field] ?? '');
    }

    if ($record['title'] === '') {
        $errors[] = 'Title is required.';
    }
    if ($record['service_date'] === '') {
        $errors[] = 'Date is required.';
    }
    if (!in_array($record['status'], SERVICE_STATUSES, true)) {
        $errors[] = 'Invalid status.';
    }

    if (!$errors) {
        $values = [
            (int) $record['student_id'] > 0 ? (int) $record['student_id'] : null,
            $record['service_date'],
            $record['title'],
            $record['details'],
            $record['status'],
        ];

        if ($id > 0) {
            $values[] = $id;
            $values[] = $slug;
            $stmt = db()->prepare(
                'UPDATE service_records SET student_id = ?, service_date = ?, title = ?, details = ?, status = ?
                 WHERE id = ? AND module = ?'
            );
        } else {
            $values[] = (int) $user['id'];
            $values[] = $slug;
            $stmt = db()->prepare(
                'INSERT INTO service_records (student_id, service_date, title, details, status, staff_id, module)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
        }

        $stmt->execute($values);
        header('Location: ' . $listUrl);
        exit;
    }
}
?>
<div class="page-head">
    <h1><?= $id > 0 ? 'Edit' : 'Add' ?> <?= e($module['record_label']) ?></h1>
    <a class="btn btn-ghost" href="<?= e($listUrl) ?>">Back to <?= e($module['label']) ?></a>
</div>

<?php foreach ($errors as $error): ?>
    <p class="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<form class="panel form-grid" method="post">
    <label>Title <input type="text" name="title" value="<?= e($record['title']) ?>" required></label>
    <label>Date <input type="date" name="service_date" value="<?= e($record['service_date']) ?>" required></label>
    <label>Student <span class="muted">(leave blank for group activities)</span>
        <select name="student_id">
            <option value="">— Group / school-wide —</option>
            <?php foreach ($students as $s): ?>
                <option value="<?= (int) $s['id'] ?>" <?= (int) $record['student_id'] === (int) $s['id'] ? 'selected' : '' ?>>
                    <?= e($s['last_name'] . ', ' . $s['first_name'] . ' (' . $s['student_number'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Status
        <select name="status">
            <?php foreach (SERVICE_STATUSES as $option): ?>
                <option value="<?= $option ?>" <?= $record['status'] === $option ? 'selected' : '' ?>><?= $option ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="full">Details <textarea name="details" rows="4"><?= e($record['details']) ?></textarea></label>
    <div class="full">
        <button class="btn btn-primary" type="submit">Save <?= e($module['record_label']) ?></button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
