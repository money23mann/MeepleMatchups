<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

function get_members(object $queries, string $selected_plan_filter) {

    // Ideally don't want to hit the database unnecessarily so we use conditionals to see which query method to run
    // Rather than running both query methods and then seeing what results to return
    // First we check, then run appropriate query, and return results for that query

    if($selected_plan_filter === '') {
        return $queries->all_members();
    }

    return $queries->filtered_members_by_plan($selected_plan_filter);
}

$page_title = "Member Data: MeepleMatchups Admin Portal";

$filters = ['standard', 'premium']; // Valid filters

$plan_to_filter_on = $_GET['plan'] ?? '';

// '' means All members
$selected_plan_filter = in_array($plan_to_filter_on, $filters, true) ? $plan_to_filter_on : '';

$members_to_display = get_members($queries, $selected_plan_filter);


view('admin/members', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'selected_plan' => $selected_plan_filter,
    'members' => $members_to_display,
]);

