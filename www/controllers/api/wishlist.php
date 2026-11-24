<?php

// GET /api/wishlist

require path_to('queries/DatabaseQueries.php');

header('Content-Type: application/json');

$id = $_GET['id'] ?? '';

if($id === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Member id is required']);
    return;
}

$queries = new DatabaseQueries();

$member = $queries->member_by_id($id);

if($member === false) {
    http_response_code(404);
    echo json_encode(['error' => 'No member found with that id']);
    return;
}

$wishlist_games = $queries->wishlist_games_for_member($id);
$featured = $queries->wishlist_featured_venues_for_member($id);

$venues_by_game = [];
foreach($featured as $row) {
    $venues_by_game[$row['game_id']][] = [
        'id' => $row['venue_id'], 
        'name' => $row['venue_name']
    ];
}

foreach($wishlist_games as $index => $game) {
    $wishlist_games[$index]['venues'] = $venues_by_game[$game['id']] ?? [];
}

echo json_encode($wishlist_games);

