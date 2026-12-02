<?php

// GET /api/member
// Purpose: get data for logged-in member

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

$preferred_venues = $queries->preferred_venues_for_member_by_id($id);
$member_connections = $queries->member_connections($id);

$member['preferred_venues'] = $preferred_venues;
$member['connections'] = $member_connections;

echo json_encode($member);
