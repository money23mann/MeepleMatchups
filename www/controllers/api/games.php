<?php

// GET /api/games

require path_to('queries/DatabaseQueries.php');

header('Content-Type: application/json');

$search = $_GET['search'] ?? '';

if($search === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Search prefix is required']);
    return;
}

$queries = new DatabaseQueries();

$ten_games = $queries->ten_games_by_title($search);

echo json_encode($ten_games);