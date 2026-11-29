<?php

// POST /api/plays
// Purpose: log a play

require path_to('queries/DatabaseQueries.php');

header('Content-Type: application/json');

function send_error($status_code, $error_message) {
    http_response_code($status_code);
    echo json_encode(['error' => $error_message]);
}

$data = json_decode(file_get_contents('php://input'), true);

$member_id = $data['member_id'] ?? '';
$game_id = $data['game_id'] ?? '';
$venue_id = $data['venue_id'] ?? '';
$played_on = trim($data['played_on'] ?? '');
$players = $data['players'] ?? [];

if(!is_int($member_id) || !is_int($game_id) || !is_int($venue_id) || $played_on === '' || !is_array($players)) {
    send_error(400, 'Member (a number), game (a number), venue (a number), date, and players are required');
    return;
}

if(count($players) < 2) {
    send_error(400, 'A play needs at least two players');
    return;
}

$used = [];
foreach($players as $player) {
    $player_id = $player['member_id'] ?? '';
    $score = $player['score'] ?? '';

    if(!is_int($player_id) || !is_int($score) || $score < 0) {
        send_error(400, 'Each player needs a member id and a score of 0 or more');
        return;
    }

    if(in_array($player_id, $used, true)) {
        send_error(400, 'Each player can only be added once');
        return;
    }

    $used[] = $player_id;
}

$queries = new DatabaseQueries();

if($queries->member_by_id($member_id) === false) {
    send_error(404, 'No member found with that id');
    return;
}

if($queries->game_information_by_id($game_id) === false) {
    send_error(404, 'No game found with that id');
    return;
}

if(empty($queries->venue_by_id($venue_id))) {
    send_error(404, 'No venue found with that id');
    return;
}

foreach($players as $player) {
    $other_member_id = $player['member_id'];

    if($other_member_id !== $member_id && $queries->members_are_connected($member_id, $other_member_id) === false) {
        send_error(400, 'You can only add yourself and your connections as players');
        return;
    }
}

$id = $queries->add_play($game_id, $venue_id, $played_on, $players);

echo json_encode(['id' => $id]);




