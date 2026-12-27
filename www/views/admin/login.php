
<?php
/**
 * @var string $page_title
 * @var string $stylesheet
 * @var string $email
 * @var ?string $error_message
 */
?>

<!DOCTYPE html>
<html lang="en">

<?php
    view('partials/document-head', [
        'page_title' => $page_title,
        'stylesheet' => $stylesheet,
    ]);
?>

<body>
    <main class="narrow">
        <h1>MeepleMatchups Admin Portal</h1>

        <?php if(isset($error_message) && $error_message !== ''): ?>
            <p class="error"><?= e($error_message) ?></p>
        <?php endif; ?>

        <form method="post" action="/admin">

           <label for="email">Email</label>
           <input type="text" id="email" name="email" placeholder="example@email.com" value="<?= e($email) ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            
            <button type="submit">Log in</button>
        </form>
    </main>
</body>
</html>