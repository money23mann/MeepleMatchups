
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
        <section id="dashboard-view">

            <header class="topbar">
                <h1>MeepleMatchups</h1>
                <button type="button" id="logout-button" class="button-secondary">Log out</button>
            </header>

            <article class="card">

                <div class="profile-head">
                    <h2>Aidan McKenzie</h2>
                    <span class="badge badge-premium">Premium</span>
                </div>

                <dl class="details">
                    <dt>Email</dt>
                    <dd>aidan.mckenzie@example.test</dd>

                    <dt>Cell</dt>
                    <dd>780-555-0106</dd>

                    <dt>Venues</dt>
                    <dd>
                        <ul class="venue-list">
                            <li>Dice &amp; Dragons (Calgary)</li>
                            <li>The Meeple Loft (Edmonton)</li>
                        </ul>
                    </dd>
                </dl>

            </article>

            <section>

                <div class="section-head">
                    <h2>My wishlist</h2>
                    <button type="button" id="log-play-button" class="button-primary">Log a Play</button>
                </div>

                <div class="add-game">
                    <label for="game-search">Add a game</label>
                    <input type="search" id="game-search" name="game_search" autocomplete="off" placeholder="Type at least 3 letters">
                    <ul class="suggestions">
                        <li><button type="button" data-game-id="21">Catan</button></li>
                        <li><button type="button" data-game-id="22">Catan: Cities &amp; Knights</button></li>
                    </ul>
                </div>

                <ul class="game-list">

                    <li class="game-card">
                        <h3>Wingspan</h3>

                        <p class="game-meta">
                            <span><span aria-hidden="true">⏱:</span> 70 min</span>
                            <span><span aria-hidden="true">👥:</span> 1-5 players</span>
                        </p>

                        <p class="game-venues">Featured at: Dice &amp; Dragons</p>
                        
                        <div class="card-actions">
                            <button type="button" class="button-secondary" data-action="find" data-game-id="12">Find a Player</button>
                            <button type="button" class="button-danger" data-action="remove" data-game-id="12">Remove</button>
                        </div>
                    </li>

                    <li class="game-card">
                        <h3>Azul</h3>

                        <p class="game-meta">
                            <span><span aria-hidden="true">⏱:</span> 45 min</span>
                            <span><span aria-hidden="true">👥:</span> 2-4 players</span>
                        </p>

                        <p class="game-venues not-featured">Not featured at any of your preferred venues</p>

                        <div class="card-actions">
                            <button type="button" class="button-secondary" data-action="find" data-game-id="34">Find a Player</button>
                            <button type="button" class="button-danger" data-action="remove" data-game-id="34">Remove</button>
                        </div>
                    </li>

                    <li class="game-card">
                        <h3>Ticket to Ride</h3>

                        <p class="game-meta">
                            <span><span aria-hidden="true">⏱:</span> 60 min</span>
                            <span><span aria-hidden="true">👥:</span> 2-5 players</span>
                        </p>

                        <p class="game-venues">Featured at: The Meeple Loft, Dice &amp; Dragons</p>
                        
                        <div class="card-actions">
                            <button type="button" class="button-secondary" data-action="find" data-game-id="57">Find a Player</button>
                            <button type="button" class="button-danger" data-action="remove" data-game-id="57">Remove</button>
                        </div>
                    </li>

                </ul>

            </section>

        </section>
    </main>
</body>
</html>