<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

function get_months(): array {

    $calgary = new DateTimeZone('America/Edmonton');
    $this_month = (new DateTime('now', $calgary))->format('Y-m');
    $last_month = (new DateTime('first day of last month', $calgary))->format('Y-m');

    return [
        'this_month' => $this_month,
        'last_month' => $last_month,
    ];
}

function add_bar_percentages(array $rows): array {

    $max = 0;
    foreach ($rows as $row) {
        if ($row['play_count'] > $max) {
            $max = $row['play_count'];
        }
    }

    $result = [];
    foreach ($rows as $row) {
        $row['pct'] = 0;
        if ($max > 0) {
            $row['pct'] = (int) round($row['play_count'] / $max * 100);
        }
        $result[] = $row;
    }
    
    return $result;
}

$months = get_months();
$this_month = $months['this_month'];
$last_month = $months['last_month'];

$page_title = 'Dashboard: MeepleMatchups Admin Portal';

$previous_login = 'September 20, 2026, 9:47PM MDT';

$month_rows = $queries->plays_this_month_vs_last_month($this_month, $last_month);
$plays_this_month = $month_rows[0]['this_month'];
$plays_last_month = $month_rows[0]['last_month'];


$plan_rows = $queries->avg_plays_per_plan($this_month);
$avg_plays_per_standard_member = 0;
$avg_plays_per_premium_member = 0;
foreach($plan_rows as $row){
    if($row['plan'] === 'standard') {
        $avg_plays_per_standard_member = $row['avg_plays'];
    } else {
        $avg_plays_per_premium_member = $row['avg_plays'];
    }
}

$weekday_plays_rows = $queries->plays_by_weekday();

$top_games_rows = $queries->top_games_this_month($this_month);

$who = $_SESSION['authorized'];

view('admin/dashboard', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'previous_login' => $previous_login,
    'plays_this_month' => $plays_this_month,
    'plays_last_month' => $plays_last_month,
    'avg_standard' => $avg_plays_per_standard_member,
    'avg_premium' => $avg_plays_per_premium_member,
    'days_of_week' => add_bar_percentages($weekday_plays_rows),
    'top_games' => add_bar_percentages($top_games_rows),
    'who' => $who,
]);


