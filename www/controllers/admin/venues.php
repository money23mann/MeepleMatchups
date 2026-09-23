<?php
$page_title = "Venue Listings: MeepleMatchups Admin Portal";

$venues_by_province = [
    ['province' => 'Alberta', 
     'venues' => [
        ['id' => 1, 'name' => 'Board and Brew Cafe'],
        ['id' => 2, 'name' => 'Calgary Public Library - Signal Hill'],
        ['id' => 3, 'name' => 'The Rolling Die'],
    ]],

    ['province' => 'British Columbia', 
     'venues' => [
        ['id' => 4, 'name' => 'Meeple Mountain Games'],
        ['id' => 5, 'name' => 'Vancouver Community Centre'],
    ]],

    ['province' => 'Ontario', 
    'venues' => [
        ['id' => 6, 'name' => 'Tabletop Corner'],
        ['id' => 7, 'name' => 'Toronto Reference Library'],
    ]],
];

$selected_venue_id = 3;
$selected_venue_name = 'The Rolling Die';
$featured_games = ['Wingspan', 'Catan'];

view('admin/venues', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'venues_by_province' => $venues_by_province,
    'selected_venue_id' => $selected_venue_id,
    'selected_venue_name' => $selected_venue_name,
    'featured_games' => $featured_games,
]);