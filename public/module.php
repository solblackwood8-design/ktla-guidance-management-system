<?php

require_once __DIR__ . '/../includes/modules.php';

$slug = $_GET['m'] ?? '';
$module = module_config($slug);

if ($module === null || isset($module['page'])) {
    header('Location: ' . ($module['page'] ?? 'index.php'));
    exit;
}

if (isset($_GET['delete'])) {
    require_login();
    $stmt = db()->prepare('DELETE FROM service_records WHERE id = ? AND module = ?');
    $stmt->execute([(int) $_GET['delete'], $slug]);
    header('Location: module.php?m=' . urlencode($slug));
    exit;
}

$pageTitle = $module['label'];
require_once __DIR__ . '/../includes/header.php';

$status = $_GET['status'] ?? '';
$sql = 'SELECT r.*, st.first_name, st.last_name, st.grade_level, st.section, u.full_name AS staff
        FROM service_records r
        LEFT JOIN students st ON st.id = r.student_id
        JOIN users u ON u.id = r.staff_id
        WHERE r.module = ?';
$params = [$slug];

if (in_array($status, SERVICE_STATUSES, true)) {
    $sql .= ' AND r.status = ?';
    $params[] = $status;
}

$sql .= ' ORDER BY r.service_date DESC, r.id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();
?>
<div class="page-head">
    <div>
        <h1><?= e($module['label']) ?></h1>
        <p class="muted"><?= e($module['description']) ?></p>
    </div>
    <a class="btn btn-primary" href="module_form.php?m=<?= e(urlencode($slug)) ?>">+ Add <?= e($module['record_label']) ?></a>
</div>

<div class="filters">
    <a class="chip <?= $status === '' ? 'active' : '' ?>" href="module.php?m=<?= e(urlencode($slug)) ?>">All</a>
    <?php foreach (SERVICE_STATUSES as $option): ?>
        <a class="chip <?= $status === $option ? 'active' : '' ?>"
           href="module.php?m=<?= e(urlencode($slug)) ?>&amp;status=<?= $option ?>"><?= $option ?></a>
    <?php endforeach; ?>
</div>

<section class="panel">
    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Title</th>
            <th>Student</th>
            <th>Details</th>
            <th>Handled By</th>
            <th>Status</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><?= e($r['service_date']) ?></td>
                <td><?= e($r['title']) ?></td>
                <td>
                    <?php if ($r['student_id'] !== null): ?>
                        <?= e($r['first_name'] . ' ' . $r['last_name']) ?><br>
                        <span class="muted"><?= e($r['grade_level'] . ' - ' . $r['section']) ?></span>
                    <?php else: ?>
                        <span class="muted">Group / school-wide</span>
                    <?php endif; ?>
                </td>
                <td><?= e($r['details']) ?></td>
                <td><?= e($r['staff']) ?></td>
                <td><span class="pill pill-<?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td class="actions">
                    <a href="module_form.php?m=<?= e(urlencode($slug)) ?>&amp;id=<?= (int) $r['id'] ?>">Edit</a>
                    <a class="danger" href="module.php?m=<?= e(urlencode($slug)) ?>&amp;delete=<?= (int) $r['id'] ?>"
                       onclick="return confirm('Delete this record?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$records): ?>
            <tr><td colspan="7" class="muted">No records yet for this module.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
