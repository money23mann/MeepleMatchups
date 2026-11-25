<?php

// POST /api/wishlist
// Purpose: add game to wishlist

require path_to('queries/DatabaseQueries.php');

header('Content-Type: application/json');

$body = json_decode(file_get_contents('php://input'), true);

$member_id = $body['member_id'] ?? '';
$game_id = $body['game_id'] ?? '';

if($member_id === '' || $game_id === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Member id and game id are required']);
    return;
}

$queries = new DatabaseQueries();

$member_exists = $queries->member_by_id($member_id); 
if($member_exists === false) {
    http_response_code(404);
    echo json_encode(['error' => 'No member found with that id']);
    return;
}

$game = $queries->game_information_by_id($game_id);
if ($game === false) {
    http_response_code(404);
    echo json_encode(['error' => 'No game found with that id']);
    return;
}

$game_already_exists = $queries->is_game_already_on_wishlist($game_id, $member_id);
if ($game_already_exists !== false) {
    http_response_code(409);
    echo json_encode(['error' => "{$game['title']} is already on your wishlist"]);
    return;
}

$queries->add_to_wishlist($game_id, $member_id);

$venues = $queries->featured_preferred_venues_for_game($game_id, $member_id);

$game['venues'] = $venues;

echo json_encode($game);



