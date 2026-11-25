<?php

// POST /api/login
// Purpose: initiate login

require path_to('queries/DatabaseQueries.php');

header('Content-Type: application/json');

$body = json_decode(file_get_contents('php://input'), true);

$email = $body['email'] ?? '';
$cell = $body['cell'] ?? '';

// If both are empty, the request is incomplete so we don't want to hit the database unnecessarily
if($email === '' && $cell === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Email or Cell is required']);
    return;
}

$queries = new DatabaseQueries();

$logged_in_with_email = false;
if($email !== '') {
    $logged_in_with_email = true;
    $row = $queries->member_by_email($email);
} elseif ($cell !== '') {
    $row = $queries->member_by_cell($cell);
}

if($row === false) {
    http_response_code(401);
    if($logged_in_with_email) {
        echo json_encode(['error' => 'No member with that email']);
    } else {
        echo json_encode(['error'=> 'No member with that cell']);
    }
    return;
}

echo json_encode(['id' => $row['id']]);

