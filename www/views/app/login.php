
<?php
/**
 * @var string $page_title
 * @var string $stylesheet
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

    <main>
        <section id="login-view" class="card login-card">
            <h1>MeepleMatchups</h1>

            <form id="login-form">

                <fieldset>
                    <legend>Log in with</legend>

                    <div class="choice-row">

                        <div class="choice">
                            <input type="radio" id="method-email" name="method" value="email" checked>
                            <label for="method-email">Email</label>
                        </div>

                        <div class="choice">
                            <input type="radio" id="method-cell" name="method" value="cell">
                            <label for="method-cell">Cell number</label>
                        </div>

                    </div>

                </fieldset>

                <div class="field">
                    <label for="login-value">Email</label>
                    <input type="text" id="login-value" name="login_value">
                </div>

                <p class="error" role="alert">We couldn't find a member with that email. Please try again.</p>

                <button type="submit" class="button-primary button-block">Log in</button>

            </form>
        </section>
    </main>
</body>
</html>