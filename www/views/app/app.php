
<?php
/**
 * @var string $page_title
 * @var string $stylesheet
 * @var string $module_script
 */
?>

<!DOCTYPE html>
<html lang="en">

<?php 
    view('partials/document-head', [
        'page_title' => $page_title,
        'stylesheet' => $stylesheet,
        'module_script' => $module_script,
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
                            <label for="method-cell">Cell Number</label>
                        </div>

                    </div>

                </fieldset>

                <div class="field">
                    <label for="login-value" id="login-label">Email</label>
                    <input type="text" id="login-value" name="login_value">
                </div>

                <p id="login-error" class="error" hidden></p>

                <button type="submit" class="button-primary button-block">Log in</button>

            </form>
        </section>

        <section id="dashboard-view" hidden>

            <header class="topbar">
                <h1>MeepleMatchups</h1>
                <button type="button" id="logout-button" class="button-secondary">Log out</button>
            </header>

            <article class="card">

                <div class="profile-head">
                    <h2 id="member-name"></h2>
                    <span id="member-plan" class="badge"></span>
                </div>

                <dl class="details">
                    <dt>Email</dt>
                    <dd id="member-email"></dd>

                    <dt>Cell</dt>
                    <dd id="member-cell"></dd>

                    <dt>Venues</dt>
                    <dd>
                        <ul id="member-venues" class="venue-list"></ul>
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
                    <ul id="suggestions" class="suggestions" hidden></ul>
                    <p id="add-message" class="notice" role="status" hidden></p>
                </div>

                <p id="wishlist-empty" class="notice" hidden>Your wishlist is empty.</p>

                <ul id="wishlist" class="game-list"></ul>

            </section>

        </section>

        <section id="find-view" hidden>
            <button type="button" id="back-button" class="button-secondary back-button">⮜ Back to Dashboard</button>

            <h1 class="eyebrow">Find a Player</h1>
            <h2 id="find-game-title" class="game-title">Game</h2>

            <p id="no-connections" class="notice" hidden>You don't have any connections yet.</p>
            <p id="no-wanters" class="notice" hidden></p>
            <p id="find-error" class="error" hidden></p>

            <ul id="player-list" class="player-list"></ul>
        </section>

    </main>

    <dialog id="play-dialog">
        <form id="play-form">
            <h2>Log a Play</h2>

            <p>
                <label>Game
                    <select id="play-game"></select>
                </label>
            </p>
            <p>
                <label>Venue
                    <select id="play-venue"></select>
                </label>
            </p>
            <p>
                <label>Date
                    <input type="date" id="play-date" autocomplete="off" required>
                </label>
            </p>

            <fieldset>
                <legend>Players</legend>

                <ul id="play-rows"></ul>
                <p><button type="button" id="add-player-button" class="button-secondary">Add Player</button></p>

            </fieldset>

            <p id="play-error" class="error" hidden></p>

            <p class="dialog-actions">
                <button type="button" id="cancel" class="button-secondary">Cancel</button>
                <button type="submit" class="button-primary">Save</button>
            </p>

        </form>
    </dialog>

    <template id="play-row-template">
        <li class="play-row">
            <label>Player
                <select class="play-player"></select>
            </label>

            <label>Score
                <input type="number" class="play-score" min="0" step="1" required>
            </label>

            <button type="button" class="remove-player button-danger">Remove</button>
        </li>
    </template>

    <template id="game-template">
        <li class="game-card">
            <h3 class="game-name"></h3>

            <p class="game-meta">
                <span><span aria-hidden="true">⏱:</span> <span class="game-time"></span></span>
                <span><span aria-hidden="true">👥:</span> <span class="game-players"></span></span>
            </p>

            <p class="game-venues"></p>

            <div class="card-actions">
                <button type="button" class="button-secondary" data-action="find">Find a Player</button>
                <button type="button" class="button-danger" data-action="remove">Remove</button>
            </div>
        </li>
    </template>

    <template id="suggestion-template">
        <li><button type="button"></button></li>
    </template>

    <template id="player-template">
        <li class="player-card">
            <h3 class="player-name"></h3>
            <p class="player-email"></p>
            <p class="player-cell"></p>
            <p class="player-contact"></p>
            <p class="player-venues"></p>
        </li>
    </template>

</body>
</html>