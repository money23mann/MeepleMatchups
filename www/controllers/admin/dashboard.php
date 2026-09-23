<?php

$page_title = 'Dashboard: MeepleMatchups Admin Portal';

$preivous_login = 'Semptember 20, 2026, 9:47PM MDT';

$plays_this_month = 40;
$plays_last_month = 50;

$avg_plays_per_standard_member = 2.5;
$avg_plays_per_premium_member = 3.5;

$plays_per_day_of_week = [
    ['label' => 'Sunday', 'count' => 1],
    ['label' => 'Monday', 'count' => 2],
    ['label' => 'Tuesday', 'count' => 3],
    ['label' => 'Wednesday', 'count' => 4],
    ['label' => 'Thursday', 'count' => 5],
    ['label' => 'Friday', 'count' => 6],
    ['label' => 'Saturday', 'count' => 7],
];

$top_games = [
    ['title' => 'Catan', 'count' => 5],
    ['title' => 'Ticket to Ride', 'count' => 10],
    ['title' => 'Carcassonne', 'count' => 15],
    ['title' => 'Pandemic', 'count' => 20],
    ['title' => '7 Wonders', 'count' => 25],
];


view('admin/dashboard', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'previous_login' => $preivous_login,
    'plays_this_month' => $plays_this_month,
    'plays_last_month' => $plays_last_month,
    'avg_standard' => $avg_plays_per_standard_member,
    'avg_premium' => $avg_plays_per_premium_member,
    'days_of_week' => $plays_per_day_of_week,
    'top_games' => $top_games,
]);


?>