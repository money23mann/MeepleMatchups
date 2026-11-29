<?php

// GET /api/players/:game_id
// Purpose: get players for a game

require path_to('queries/DatabaseQueries.php');

header('Content-Type: application/json');

$game_id = $_GET['game_id'] ?? '';
$member_id = $_GET['member_id'] ?? '';

if($game_id === '' || $member_id === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Game id and member id are required']);
    return;
}

$queries = new DatabaseQueries();

$member = $queries->member_by_id($member_id);

if($member === false) {
    http_response_code(404);
    echo json_encode(['error' => 'No member found with that id']);
    return;
}

$game = $queries->game_information_by_id($game_id);

if($game === false) {
    http_response_code(404);
    echo json_encode(['error' => 'No game found with that id']);
    return;
}

$connection_count = $queries->connection_count_for_member($member_id);
$players = $queries->connections_wanting_game($game_id, $member_id);

foreach($players as $index => $player) {
    $players[$index]['preferred_venues'] = $queries->preferred_venues_for_member_by_id($player['id']);
}

echo json_encode([
    'connection_count' => $connection_count,
    'players' => $players,
]);




