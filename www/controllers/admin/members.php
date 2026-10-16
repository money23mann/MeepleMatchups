<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

$page_title = "Member Data: MeepleMatchups Admin Portal";

$members = $queries->all_members_data();

view('admin/members', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'members' => $members,
]);

