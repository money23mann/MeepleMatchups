<?php

$page_title = 'MeepleMatchups Admin Portal';

$flash_message = $_SESSION['flash_message'] ?? '';
$flash_email = $_SESSION['flash_email'] ?? '';

unset($_SESSION['flash_message'], $_SESSION['flash_email']);

view('admin/login', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
    'email' => $flash_email,
    'error_message' => $flash_message,
]);

