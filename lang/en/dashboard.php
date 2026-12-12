<?php

return [
    'page_title' => 'Facility Service Overview',
    'greeting' => 'On duty, :name',
    'greeting_reporter' => 'Hello, :name',

    'scope_badge' => [
        'global' => 'Global Campus Analytics',
        'operational' => 'Officer Queue & Duty Desk',
        'personal' => 'Personal Submission Summary',
    ],

    'scope_description' => [
        'global' => 'Monitor all Faculty of Science and Technology facility reports, category workload distribution, and service satisfaction index.',
        'operational' => 'Focus on unclaimed pending tickets and resolving facility damage reports assigned to you.',
        'personal' => 'Track the progress of facility reports you submitted and rate completed repairs.',
    ],

    'actions' => [
        'create_report' => 'Submit New Report',
        'view_all_reports' => 'Manage All Reports',
        'view_my_tasks' => 'Open My Tasks',
        'view_my_history' => 'Report History',
        'open_facility_map' => 'Campus Facility Map',
        'operations_desk' => 'Operations Desk',
        'admin_overview' => 'Account Directory',
    ],

    'kpi' => [
        'total_reports' => 'Total reports',
        'my_submissions' => 'My reports',
        'scoped_queue' => 'Queue scope',
        'pending' => 'Pending review',
        'unassigned_queue' => 'Unassigned queue',
        'in_progress' => 'In progress',
        'my_active_tasks' => 'My active tasks',
        'resolved' => 'Resolved',
        'my_resolved' => 'Resolved by me',
        'rejected' => 'Rejected',
        'resolution_rate' => 'Resolution rate',
    ],

    'rating_card' => [
        'title_global' => 'Handling Satisfaction Index',
        'title_operational' => 'Your Task Handling Quality',
        'title_personal' => 'Your Service Ratings',
        'out_of' => 'out of 5.0',
        'based_on' => ':count reporter review|:count reporter reviews',
        'empty' => 'No service ratings recorded in this scope yet.',
        'latest_feedback' => 'Latest review',
        'awaiting_rating_notice' => '{1} :count resolved report is awaiting your rating.|[2,*] :count resolved reports are awaiting your rating.',
        'unassigned_notice' => ':count pending reports await officer assignment.',
    ],

    'charts' => [
        'status_title' => 'Reports by Handling Status',
        'status_subtitle' => 'Ticket breakdown across current handling stages.',
        'status_total_label' => 'Total tickets',
        'category_title' => 'Reports by Facility Category',
        'category_subtitle' => 'Comparison of active and closed tickets across facility categories.',
        'series_active' => 'Active (Pending & In Progress)',
        'series_completed' => 'Resolved / Closed',
        'empty_status' => 'No reports recorded',
    ],

    'recent_reports' => [
        'title_global' => 'Latest Damage Reports',
        'title_operational' => 'Recent Queue & Assigned Tasks',
        'title_personal' => 'Your Recent Reports',
        'view_all' => 'View all',
        'col_ticket' => 'Ticket & Issue',
        'col_location' => 'Location & Category',
        'col_status' => 'Status',
        'col_priority' => 'Priority',
        'empty_title' => 'No reports recorded yet',
        'empty_hint_reporter' => 'Use the Submit New Report button to report a facility issue on campus.',
        'empty_hint_staff' => 'There are no new queued tickets or active tasks in your current scope.',
    ],

    'hotspots' => [
        'title' => 'Building Hotspots & Facility Map',
        'subtitle' => 'Active report summary across academic and laboratory buildings.',
        'open_map' => 'Open map',
        'rooms_count' => ':count registered rooms',
        'active_badge' => ':count active',
        'clear_badge' => 'All clear',
        'total_caption' => ':count total reports',
    ],

    'role_panel_heading' => 'Your account access scope',
    'quick_actions_heading' => 'Workspace shortcuts',
    'action_edit_profile' => 'Manage profile & password',
    'action_operations_desk' => 'Open officer operations desk',
    'action_admin_overview' => 'Open account & system directory',

    'metrics_total_accounts' => 'Registered accounts',
    'metrics_admins' => 'Administrators',
    'metrics_staff' => 'Facility officers',
    'metrics_reporters' => 'Campus reporters',

    'identity_card_title' => 'Registered campus identity',
    'field_role' => 'System role',
    'field_identity' => 'Identity number',
    'field_unit' => 'Department / program',
    'field_phone' => 'Active contact',
    'field_locale' => 'Preferred language',
    'not_filled' => 'Not provided',

    'col_name' => 'Full name',
    'col_identity' => 'ID Number',
    'col_unit' => 'Department',
    'col_role' => 'Role',
    'col_status' => 'Status',

    'admin_overview_title' => 'Account Directory & System Readiness',
    'admin_overview_subtitle' => 'Administrator-only workspace verifying registered accounts and role boundaries.',
    'operations_desk_title' => 'Facility Operations Desk',
    'operations_desk_subtitle' => 'Shared workspace for Administrators and Facility Officers coordinating field teams.',
    'operations_roster_title' => 'Active FST facility personnel',
];
