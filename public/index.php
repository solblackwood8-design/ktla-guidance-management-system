<?php

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';

$totalStudents = (int) db()->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalSessions = (int) db()->query('SELECT COUNT(*) FROM counseling_sessions')->fetchColumn();
$openCases = (int) db()->query(
    "SELECT (SELECT COUNT(*) FROM counseling_sessions WHERE status <> 'Resolved')
          + (SELECT COUNT(*) FROM service_records WHERE status <> 'Resolved')"
)->fetchColumn();

$serviceCounts = db()->query(
    'SELECT module, COUNT(*) AS total FROM service_records GROUP BY module'
)->fetchAll(PDO::FETCH_KEY_PAIR);
$moduleCounts = $serviceCounts + [
    'student-inventory' => $totalStudents,
    'counseling' => $totalSessions,
];

$byType = db()->query(
    'SELECT session_type, COUNT(*) AS total FROM counseling_sessions GROUP BY session_type ORDER BY total DESC'
)->fetchAll();

$recent = db()->query(
    'SELECT s.session_date, s.session_type, s.status, s.concern,
            st.first_name, st.last_name, st.grade_level, st.section
     FROM counseling_sessions s
     JOIN students st ON st.id = s.student_id
     ORDER BY s.session_date DESC, s.id DESC
     LIMIT 8'
)->fetchAll();
?>
<h1>Dashboard</h1>

<section class="cards">
    <div class="card">
        <span class="card-label">Enrolled Students</span>
        <span class="card-value"><?= $totalStudents ?></span>
    </div>
    <div class="card">
        <span class="card-label">Counseling Sessions</span>
        <span class="card-value"><?= $totalSessions ?></span>
    </div>
    <div class="card">
        <span class="card-label">Open / Ongoing Cases</span>
        <span class="card-value"><?= $openCases ?></span>
    </div>
</section>

<section class="panel">
    <h2>Guidance Modules</h2>
    <div class="module-grid">
        <?php foreach (GUIDANCE_MODULES as $tileSlug => $tileModule): ?>
            <a class="module-tile" href="<?= e(module_url($tileSlug, $tileModule)) ?>">
                <span class="nav-icon"><?= e($tileModule['icon']) ?></span>
                <span class="module-name"><?= e($tileModule['label']) ?></span>
                <span class="module-count"><?= (int) ($moduleCounts[$tileSlug] ?? 0) ?> records</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="panel">
    <h2>Sessions by Type</h2>
    <?php if (!$byType): ?>
        <p class="muted">No sessions recorded yet.</p>
    <?php else: ?>
        <ul class="bars">
            <?php $max = max(array_column($byType, 'total')); ?>
            <?php foreach ($byType as $row): ?>
                <li>
                    <span class="bar-label"><?= e($row['session_type']) ?></span>
                    <span class="bar" style="width: <?= (int) round(($row['total'] / $max) * 100) ?>%"></span>
                    <span class="bar-value"><?= (int) $row['total'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section class="panel">
    <h2>Recent Counseling Sessions</h2>
    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Student</th>
            <th>Grade &amp; Section</th>
            <th>Type</th>
            <th>Concern</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($recent as $row): ?>
            <tr>
                <td><?= e($row['session_date']) ?></td>
                <td><?= e($row['first_name'] . ' ' . $row['last_name']) ?></td>
                <td><?= e($row['grade_level'] . ' - ' . $row['section']) ?></td>
                <td><?= e($row['session_type']) ?></td>
                <td><?= e($row['concern']) ?></td>
                <td><span class="pill pill-<?= strtolower($row['status']) ?>"><?= e($row['status']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$recent): ?>
            <tr><td colspan="6" class="muted">No sessions recorded yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
