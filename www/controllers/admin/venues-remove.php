<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

$venue_id = $_GET['venue'] ?? '';
$game_id = $_GET['game'] ?? '';

// Check and clean
$venue_id = filter_var($venue_id, FILTER_VALIDATE_INT);
$game_id = filter_var($game_id, FILTER_VALIDATE_INT);

if($venue_id === false || $game_id === false) {
    redirect('/admin/venues');
}

$venue_rows = $queries->venue_by_id($venue_id); // Does that venue even exist
$game_rows = $queries->find_game_by_id($game_id); // Does that game even exist
$featured_game_rows = $queries->find_featured_game($venue_id, $game_id); // Does THAT venue have THAT game

if(!isset($venue_rows[0]) || !isset($game_rows[0]) || !isset($featured_game_rows[0])) {
    redirect('/admin/venues?venue=' . $venue_id);
}

$queries->remove_game($venue_id, $game_id);

$_SESSION['flash_message'] = "'{$game_rows[0]['title']}' removed!";
redirect('/admin/venues?venue=' . $venue_id);

