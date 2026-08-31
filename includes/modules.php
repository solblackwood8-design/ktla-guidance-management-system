<?php

require_once __DIR__ . '/auth.php';

/**
 * The ten core guidance modules shown in the sidebar.
 *
 * Modules with a `page` are backed by their own dedicated screens. The rest are
 * served by module.php / module_form.php, which store their records in the
 * shared `service_records` table keyed by the module slug.
 */
const GUIDANCE_MODULES = [
    'student-inventory' => [
        'label' => 'Student Inventory',
        'icon' => 'SI',
        'page' => 'students.php',
        'pages' => ['students.php', 'student_form.php'],
        'description' => 'Cumulative records and personal data of every enrolled student.',
        'record_label' => 'Student',
    ],
    'information-services' => [
        'label' => 'Information Services',
        'icon' => 'IS',
        'description' => 'Orientations, bulletins and materials that inform students and parents.',
        'record_label' => 'Information Activity',
    ],
    'wellness-prevention' => [
        'label' => 'Wellness & Prevention',
        'icon' => 'WP',
        'description' => 'Mental health, anti-bullying and preventive wellness programs.',
        'record_label' => 'Wellness Activity',
    ],
    'counseling' => [
        'label' => 'Counseling',
        'icon' => 'CO',
        'page' => 'sessions.php',
        'pages' => ['sessions.php', 'session_form.php'],
        'description' => 'Individual and group counseling session logs.',
        'record_label' => 'Session',
    ],
    'testing' => [
        'label' => 'Testing',
        'icon' => 'TE',
        'description' => 'Psychological, aptitude and personality test administration and results.',
        'record_label' => 'Test Record',
    ],
    'career-guidance' => [
        'label' => 'Career Guidance',
        'icon' => 'CG',
        'description' => 'Career orientation, tracking decisions and college placement support.',
        'record_label' => 'Career Activity',
    ],
    'consultation' => [
        'label' => 'Consultation',
        'icon' => 'CN',
        'description' => 'Conferences with teachers, parents and administrators about a student.',
        'record_label' => 'Consultation',
    ],
    'follow-up' => [
        'label' => 'Follow-up',
        'icon' => 'FU',
        'description' => 'Monitoring of students after counseling, referral or intervention.',
        'record_label' => 'Follow-up',
    ],
    'referral' => [
        'label' => 'Referral',
        'icon' => 'RF',
        'description' => 'Endorsements to specialists, agencies or other school offices.',
        'record_label' => 'Referral',
    ],
    'homeroom-guidance' => [
        'label' => 'Homeroom Guidance',
        'icon' => 'HG',
        'description' => 'Homeroom guidance lessons and class-level activities.',
        'record_label' => 'Homeroom Activity',
    ],
];

const SERVICE_STATUSES = ['Open', 'Ongoing', 'Resolved'];

function module_config(string $slug): ?array
{
    return GUIDANCE_MODULES[$slug] ?? null;
}

function module_url(string $slug, array $module): string
{
    return $module['page'] ?? 'module.php?m=' . urlencode($slug);
}

function active_module_slug(string $page, string $requestedSlug): string
{
    foreach (GUIDANCE_MODULES as $slug => $module) {
        if (in_array($page, $module['pages'] ?? [], true)) {
            return $slug;
        }
    }

    return isset(GUIDANCE_MODULES[$requestedSlug]) ? $requestedSlug : '';
}
