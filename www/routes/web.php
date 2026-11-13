<?php

$router->add("GET", "/", "app/index.php");

$router->add('GET','/admin','admin/login.php');
$router->add('POST','/admin','admin/login-submit.php');
$router->add('GET','/admin/logout','admin/logout.php');

$router->add('GET','/admin/dashboard','admin/dashboard.php')->restrict('/admin');

$router->add('GET','/admin/members','admin/members.php')->restrict('/admin');

$router->add('GET','/admin/venues','admin/venues.php')->restrict('/admin');
// For adding featured games to venue using a methd="post" form
$router->add('POST','/admin/venues/add','admin/venues-add.php')->restrict('/admin');
// For removing featured games from venue using hyperlink (url)
$router->add('GET','/admin/venues/remove','admin/venues-remove.php')->restrict('/admin');


$router->add('GET', '/public/login', 'app/login.php');
$router->add('GET', '/public/dashboard', 'app/dashboard.php');
$router->add('GET', '/public/find-a-player', 'app/find-a-player.php');

