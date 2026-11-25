<?php

// DELETE /api/wishlist/:game_id
// Purpose: delete game from wishlist

require path_to('queries/DatabaseQueries.php');

$game_id = $_GET['game_id'] ?? '';
$member_id = $_GET['member_id'] ?? '';

header('Content-Type: application/json');

if($member_id === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Member id is required']);
    return;
}

$queries = new DatabaseQueries();

$deleted = $queries->remove_from_wishlist($game_id, $member_id);

if($deleted === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'This member does not have that game wishlisted']);
    return;
}

echo json_encode(['deleted' => true]);

