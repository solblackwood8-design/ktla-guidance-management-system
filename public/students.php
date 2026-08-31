<?php

require_once __DIR__ . '/../includes/auth.php';

if (isset($_GET['delete'])) {
    require_login();
    $stmt = db()->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([(int) $_GET['delete']]);
    header('Location: students.php');
    exit;
}

$pageTitle = 'Student Inventory';
require_once __DIR__ . '/../includes/header.php';

$search = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM students';
$params = [];

if ($search !== '') {
    $sql .= ' WHERE student_number LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR grade_level LIKE ? OR section LIKE ?';
    $params = array_fill(0, 5, '%' . $search . '%');
}

$sql .= ' ORDER BY last_name, first_name';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>
<div class="page-head">
    <div>
        <h1>Student Inventory</h1>
        <p class="muted">Cumulative records and personal data of every enrolled student.</p>
    </div>
    <a class="btn btn-primary" href="student_form.php">+ Add Student</a>
</div>

<form class="searchbar" method="get">
    <input type="search" name="q" placeholder="Search by name, student no., grade or section" value="<?= e($search) ?>">
    <button class="btn" type="submit">Search</button>
    <?php if ($search !== ''): ?><a class="btn btn-ghost" href="students.php">Clear</a><?php endif; ?>
</form>

<section class="panel">
    <table>
        <thead>
        <tr>
            <th>Student No.</th>
            <th>Name</th>
            <th>Grade &amp; Section</th>
            <th>Gender</th>
            <th>Guardian</th>
            <th>Contact</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= e($s['student_number']) ?></td>
                <td><?= e($s['last_name'] . ', ' . $s['first_name']) ?></td>
                <td><?= e($s['grade_level'] . ' - ' . $s['section']) ?></td>
                <td><?= e($s['gender']) ?></td>
                <td><?= e($s['guardian_name']) ?></td>
                <td><?= e($s['contact_number']) ?></td>
                <td class="actions">
                    <a href="student_form.php?id=<?= (int) $s['id'] ?>">Edit</a>
                    <a class="danger" href="students.php?delete=<?= (int) $s['id'] ?>"
                       onclick="return confirm('Delete this student? All of their guidance records will be deleted too.')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$students): ?>
            <tr><td colspan="7" class="muted">No students found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
