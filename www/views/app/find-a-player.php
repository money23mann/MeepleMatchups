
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
        <section id="find-view">
            <button type="button" id="back-button" class="button-secondary back-button">⮜ Back to Dashboard</button>

            <h1 class="eyebrow">Find a Player</h1>
            <h2 class="game-title">Wingspan</h2>

            <!-- Gooing to use JS to alter the state so only one shows. -->

            <p class="notice">You don't have any connections yet.</p>

            <p class="notice">None of your connections want to play Wingspan.</p>

            <ul class="player-list">

                <li class="player-card">
                    <h3>Ben Rossi</h3>
                    <dl class="details">
                        <dt>Email</dt>
                        <dd>ben.rossi@example.test</dd>

                        <dt>Cell</dt>
                        <dd>403-555-0199</dd>

                        <dt>Prefers</dt>
                        <dd><span class="badge">Cell</span></dd>

                        <dt>Venues</dt>
                        <dd>Dice &amp; Dragons (Calgary)</dd>
                    </dl>
                </li>

                <li class="player-card">
                    <h3>Priya Nair</h3>
                    <dl class="details">
                        <dt>Email</dt>
                        <dd>priya.nair@example.test</dd>

                        <dt>Cell</dt>
                        <dd>587-555-0142</dd>

                        <dt>Prefers</dt>
                        <dd><span class="badge">Email</span></dd>

                        <dt>Venues</dt>
                        <dd>The Meeple Loft (Edmonton), Roll &amp; Read Café (Red Deer)</dd>
                    </dl>
                </li>

            </ul>
            
        </section>
    </main>
</body>
</html>