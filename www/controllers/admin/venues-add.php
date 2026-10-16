<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

function redirect_back_to_with_message(string $url_to_previous_venue, string $message): void {
    $_SESSION['flash_message'] = $message;
    redirect($url_to_previous_venue);
}

$venue_id = $_POST['venue'] ?? '';
$game_title = $_POST['game_title'] ?? '';

// Check and clean
$venue_id = filter_var($venue_id, FILTER_VALIDATE_INT);
$game_title = trim($game_title);

if($venue_id === false) {
    redirect('/admin/venues');
}

$venue_rows = $queries->venue_by_id($venue_id);
// Venue doesn't exist so venue to even go back to 
if (!isset($venue_rows[0])) {
    redirect('/admin/venues');
}

$back_to = '/admin/venues?venue=' . $venue_id;

if($game_title === '') {
    redirect_back_to_with_message($back_to, 'Please enter a game title.');
}

$game_rows = $queries->find_game_by_title($game_title);

if(!isset($game_rows[0])) {
    redirect_back_to_with_message($back_to, 'No game found for that title.');
} else {
    $game_id = $game_rows[0]['id'];
}

$game_already_there = $queries->find_featured_game($venue_id, $game_id);
if(isset($game_already_there[0])) {
    redirect_back_to_with_message($back_to, "'{$game_rows[0]['title']}' game is already featured at this venue.");
}

$featured_games = $queries->featured_games_for_venue($venue_id);
if(count($featured_games) >= 3) {
    redirect_back_to_with_message($back_to, "A venue can only feature 3 games. If you'd like to add '{$game_rows[0]['title']}', please remove a game first.");
}

// Didn't store in a variable because the query method isn't returning anything (no fetchAll())
$queries->add_game($venue_id, $game_id);
redirect_back_to_with_message($back_to, "'{$game_rows[0]['title']}' was added!"); 
// Didn't use $game_title since the user might have only used lowercase when adding





