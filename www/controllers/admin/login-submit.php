<?php

require path_to('queries/DatabaseQueries.php');
$queries = new DatabaseQueries();

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$administrator = $queries->administrator_by_email($email);

if($administrator !== null && password_verify($password, $administrator['digest'])) {
    session_regenerate_id(true);

    $_SESSION['authorized'] = [
        'admin_id' => $administrator['id'],
        'admin_email' => $administrator['email'],
    ];

    redirect('/admin/dashboard');

}

$_SESSION['flash_message'] = 'Invalid email or password. Please try again.';
$_SESSION['flash_email'] = $email;

redirect('/admin');


