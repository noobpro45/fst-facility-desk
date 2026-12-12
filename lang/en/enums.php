<?php

return [
    'role' => [
        'admin' => 'Administrator',
        'petugas' => 'Facility Officer',
        'pelapor' => 'Campus Reporter',
    ],
    'role_desc' => [
        'admin' => 'Manages master facility records, officer accounts, and faculty-wide service oversight.',
        'petugas' => 'Verifies incoming reports, carries out on-site repairs, and updates handling status.',
        'pelapor' => 'Submits campus facility damage reports and tracks repair progress.',
    ],
    'status' => [
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
        'rejected' => 'Rejected',
    ],
    'priority' => [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ],
];
