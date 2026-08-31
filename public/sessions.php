<?php

require_once __DIR__ . '/../includes/auth.php';

if (isset($_GET['delete'])) {
    require_login();
    $stmt = db()->prepare('DELETE FROM counseling_sessions WHERE id = ?');
    $stmt->execute([(int) $_GET['delete']]);
    header('Location: sessions.php');
    exit;
}

$pageTitle = 'Counseling';
require_once __DIR__ . '/../includes/header.php';

$status = $_GET['status'] ?? '';
$sql = 'SELECT s.*, st.first_name, st.last_name, st.grade_level, st.section, u.full_name AS counselor
        FROM counseling_sessions s
        JOIN students st ON st.id = s.student_id
        JOIN users u ON u.id = s.counselor_id';
$params = [];

if (in_array($status, ['Open', 'Ongoing', 'Resolved'], true)) {
    $sql .= ' WHERE s.status = ?';
    $params[] = $status;
}

$sql .= ' ORDER BY s.session_date DESC, s.id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$sessions = $stmt->fetchAll();
?>
<div class="page-head">
    <div>
        <h1>Counseling</h1>
        <p class="muted">Individual and group counseling session logs.</p>
    </div>
    <a class="btn btn-primary" href="session_form.php">+ Log Session</a>
</div>

<div class="filters">
    <?php foreach (['' => 'All', 'Open' => 'Open', 'Ongoing' => 'Ongoing', 'Resolved' => 'Resolved'] as $value => $label): ?>
        <a class="chip <?= $status === $value ? 'active' : '' ?>"
           href="sessions.php<?= $value === '' ? '' : '?status=' . $value ?>"><?= $label ?></a>
    <?php endforeach; ?>
</div>

<section class="panel">
    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Student</th>
            <th>Type</th>
            <th>Concern</th>
            <th>Action Taken</th>
            <th>Counselor</th>
            <th>Status</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($sessions as $s): ?>
            <tr>
                <td><?= e($s['session_date']) ?></td>
                <td><?= e($s['first_name'] . ' ' . $s['last_name']) ?><br>
                    <span class="muted"><?= e($s['grade_level'] . ' - ' . $s['section']) ?></span></td>
                <td><?= e($s['session_type']) ?></td>
                <td><?= e($s['concern']) ?></td>
                <td><?= e($s['action_taken']) ?></td>
                <td><?= e($s['counselor']) ?></td>
                <td><span class="pill pill-<?= strtolower($s['status']) ?>"><?= e($s['status']) ?></span></td>
                <td class="actions">
                    <a href="session_form.php?id=<?= (int) $s['id'] ?>">Edit</a>
                    <a class="danger" href="sessions.php?delete=<?= (int) $s['id'] ?>"
                       onclick="return confirm('Delete this session record?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$sessions): ?>
            <tr><td colspan="8" class="muted">No sessions found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
