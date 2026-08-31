<?php

/**
 * Seeds demo accounts and sample guidance records.
 * Usage: php database/seed.php
 */

require_once __DIR__ . '/../config/database.php';

$pdo = db();

$users = [
    ['admin', 'admin123', 'Ms. Ella Magalona', 'admin'],
    ['counselor', 'counselor123', 'Mr. Jose Ramirez', 'counselor'],
];

foreach ($users as [$username, $password, $fullName, $role]) {
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), full_name = VALUES(full_name), role = VALUES(role)'
    );
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $fullName, $role]);
}

$students = [
    ['2024-0001', 'Andrea', 'Santos', 'Grade 10', 'Sampaguita', 'Female', '2009-03-14', 'Marites Santos', '0917-555-0101', '12 Rizal St., Quezon City'],
    ['2024-0002', 'Miguel', 'Cruz', 'Grade 9', 'Ilang-Ilang', 'Male', '2010-07-02', 'Roberto Cruz', '0918-555-0102', '45 Bonifacio Ave., Quezon City'],
    ['2024-0003', 'Kyla', 'Reyes', 'Grade 11', 'STEM-A', 'Female', '2008-11-25', 'Anna Reyes', '0919-555-0103', '8 Mabini St., Caloocan'],
    ['2024-0004', 'Paolo', 'Dela Cruz', 'Grade 12', 'ABM-B', 'Male', '2007-05-09', 'Lito Dela Cruz', '0920-555-0104', '77 Katipunan Rd., Quezon City'],
    ['2024-0005', 'Bea', 'Villanueva', 'Grade 8', 'Rosal', 'Female', '2011-01-30', 'Grace Villanueva', '0921-555-0105', '3 Aguinaldo St., Valenzuela'],
];

foreach ($students as $student) {
    $stmt = $pdo->prepare(
        'INSERT INTO students (student_number, first_name, last_name, grade_level, section, gender, birth_date,
         guardian_name, contact_number, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE first_name = VALUES(first_name)'
    );
    $stmt->execute($student);
}

$counselorId = (int) $pdo->query("SELECT id FROM users WHERE username = 'counselor'")->fetchColumn();
$studentIds = $pdo->query('SELECT student_number, id FROM students')->fetchAll(PDO::FETCH_KEY_PAIR);

$sessions = [
    ['2024-0001', '2026-08-24', 'Academic', 'Declining grades in Mathematics after transferring sections.', 'Referred to peer tutoring; weekly progress check scheduled.', 'Ongoing'],
    ['2024-0002', '2026-08-25', 'Behavioral', 'Repeated tardiness and classroom disruption.', 'Parent conference held; behavior contract signed.', 'Ongoing'],
    ['2024-0003', '2026-08-26', 'Career', 'Undecided between engineering and medical track for college.', 'Administered career interest inventory.', 'Resolved'],
    ['2024-0004', '2026-08-27', 'Personal', 'Anxiety over upcoming college entrance examinations.', 'Taught coping techniques; follow-up in two weeks.', 'Open'],
    ['2024-0005', '2026-08-28', 'Referral', 'Adviser referral for suspected bullying incident.', 'Interviewed involved students; case escalated to discipline committee.', 'Open'],
    ['2024-0001', '2026-08-29', 'Personal', 'Difficulty adjusting to new classmates.', 'Buddy system arranged with class officers.', 'Resolved'],
];

foreach ($sessions as [$studentNumber, $date, $type, $concern, $action, $status]) {
    $stmt = $pdo->prepare(
        'INSERT INTO counseling_sessions (student_id, counselor_id, session_date, session_type, concern, action_taken, status)
         SELECT ?, ?, ?, ?, ?, ?, ? FROM DUAL
         WHERE NOT EXISTS (SELECT 1 FROM counseling_sessions WHERE student_id = ? AND session_date = ? AND session_type = ?)'
    );
    $stmt->execute([
        $studentIds[$studentNumber], $counselorId, $date, $type, $concern, $action, $status,
        $studentIds[$studentNumber], $date, $type,
    ]);
}

echo "Seed complete. Login with admin/admin123 or counselor/counselor123.\n";
