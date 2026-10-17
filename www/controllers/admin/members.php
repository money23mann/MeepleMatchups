<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

function member_display_with_or_without_filter(object $queries, string $sorting_direction): array {

    $filters = ['standard', 'premium']; // Valid filters

    $plan_to_filter_on = $_GET['plan'] ?? '';

    // '' means All members
    $selected_plan_filter = in_array($plan_to_filter_on, $filters, true) ? $plan_to_filter_on : '';

    $members = $queries->members_filtered_and_sorted($selected_plan_filter, $sorting_direction);

    return [$selected_plan_filter, $members];

}

function get_sorting_direction(): string {

    $sort_direction = $_GET['sort'] ?? 'asc';

    if($sort_direction !== 'asc' && $sort_direction !== 'desc') {
        $sort_direction = 'asc';
    }

    return $sort_direction;
}

function next_dir(string $sort_direction) {
    return $sort_direction === 'asc' ? 'desc' : 'asc';
}

function arrow(string $sort_direction) {
    return $sort_direction === 'asc' ? '▲' : '▼';
}

$page_title = "Member Data: MeepleMatchups Admin Portal";

$sorting_direction = get_sorting_direction();
$result = member_display_with_or_without_filter($queries, $sorting_direction);

$selected_plan_filter = $result[0];
$members = $result[1];

$next_name_dir = next_dir($sorting_direction);
$arrow = arrow($sorting_direction);

$sort_link_params = [
    'plan' => $selected_plan_filter,
    'sort' => $next_name_dir,
];
$href = '/admin/members?';
$query_strings = http_build_query($sort_link_params);
$complete_url = $href . $query_strings;

$possible_headings = [
    'asc' => 'A to Z',
    'desc' => 'Z to A',
];
$heading = "Sorted by name {$possible_headings[$sorting_direction]}";

view('admin/members', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'selected_plan' => $selected_plan_filter,
    'sorting_direction' => $sorting_direction,
    'members' => $members,
    'arrow' => $arrow,
    'url' => $complete_url,
    'sort_indicator_header' => $heading,
]);

