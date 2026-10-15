<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

$page_title = 'Venue Listings: MeepleMatchups Admin Portal';

// How it should look:
// (From when I hardcoded in week 2)
//$venues_by_province = [
//     ['province' => 'Alberta', 
//      'venues' => [
//         ['id' => 1, 'name' => 'Board and Brew Cafe'],
//         ['id' => 2, 'name' => 'Calgary Public Library - Signal Hill'],
//         ['id' => 3, 'name' => 'The Rolling Die'],
//     ]],
//     ...
// ];

$venues_rows = $queries->venues_by_province();
$venues_grouped_by_province = [];
$current_province = null;
$province_index = -1; // No province groups exist yet

foreach($venues_rows as $row) {

    if($row['province'] !== $current_province) {

        $venues_grouped_by_province[] = [
            'province' => $row['province'], 
            'venues' => [],
        ];

        $current_province = $row['province'];
        $province_index++;
    }

    $venues_grouped_by_province[$province_index]['venues'][] = ['id' => $row['id'], 'name' => $row['name']];
}

$selected_venue_id = null;
$selected_venue_name = null;
$selected_venue_featured_games = [];

$user_input_venue = $_GET['venue'] ?? '';

$requested_venue = filter_var($user_input_venue, FILTER_VALIDATE_INT, [
    'options' => ['min-range' => 1, 'max-range' => 100]
]);

if($requested_venue !== false) {

    $selected_venue_rows = $queries->venue_by_id($requested_venue);

    if(isset($selected_venue_rows[0])){
        $selected_venue_id = $selected_venue_rows[0]['id'];
        $selected_venue_name = $selected_venue_rows[0]['name'];

        $selected_venue_featured_games = $queries->featured_games_for_venue($selected_venue_id);
    }
}

$flash_message = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);

view('admin/venues', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'venues_by_province' => $venues_grouped_by_province,
    'selected_venue_id' => $selected_venue_id,
    'selected_venue_name' => $selected_venue_name,
    'featured_games' => $selected_venue_featured_games,
    'flash_message' => $flash_message,
]);