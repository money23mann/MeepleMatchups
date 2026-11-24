<?php

// GET APIs
$router->add('GET', '/api/member', 'api/member.php');
$router->add('GET', '/api/wishlist', 'api/wishlist.php');
$router->add('GET', '/api/games', 'api/games.php');

// POST APIs
$router->add('POST', '/api/login', 'api/login.php');

// DELETE APIs
$router->add('DELETE', '/api/wishlist/:game_id', 'api/wishlist-delete.php');