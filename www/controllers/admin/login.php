<?php

$page_title = 'MeepleMatchups Admin Portal';
$old_email = '';
$error_message = null;

view('admin/login', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'old_email' => $old_email,
    'error_message' => $error_message,
]);

?>