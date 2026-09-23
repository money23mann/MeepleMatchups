<?php

$page_title = "Member Data: MeepleMatchups Admin Portal";

$members = [
    ['name' => 'Jordan Lee', 'email' => 'jordan.lee@example.com', 'cell' => '403-555-0142', 'plan' => 'Standard', 'enrolled' => '2026-01-14', 'plays' => 8],
    ['name' => 'Priya Nair', 'email' => 'priya.nair@example.com', 'cell' => null, 'plan' => 'Premium', 'enrolled' => '2025-11-02', 'plays' => 21],
    ['name' => 'Sam Okafor', 'email' => 'sam.okafor@example.com', 'cell' => '780-555-0110', 'plan' => 'Standard', 'enrolled' => '2026-03-30', 'plays' => 3],
];

foreach($members as $member) {
    if(!isset($member['cell'])) {
        $member['cell'] = 'Not Provided';
    }
}

view('admin/members', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'members' => $members,
]);

?>