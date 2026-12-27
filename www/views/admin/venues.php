

<?php
/**
 * @var string $page_title
 * @var string $stylesheet
 * @var array $venues_by_province
 * @var ?int $selected_venue_id
 * @var ?string $selected_venue_name
 * @var array $featured_games
 * @var string $flash_message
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

    <?php view('partials/admin-navigation'); ?>

    <main>

        <h1>Venue Listings</h1>

        <?php if(isset($selected_venue_id)): ?>

            <h2>Featured Games at "<?= e($selected_venue_name) ?>"</h2>

            <?php if (!empty($flash_message)): ?>
                <p class="flash"><?= e($flash_message) ?></p>
            <?php endif; ?>

            <?php if (isset($featured_games[0])): ?>
                
                <ul class="featured-list">
                    <?php foreach ($featured_games as $game): ?>
                        <li>
                            <?= e($game['title']) ?>
                            <a class="remove-link" href="/admin/venues/remove?venue=<?= e($selected_venue_id) ?>&amp;game=<?= e($game['id']) ?>">Remove</a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php else: ?>
                <p>No games featured at this venue.</p>
            <?php endif; ?>

            <form method="post" action="/admin/venues/add">
                <input type="hidden" name="venue" value="<?= e($selected_venue_id) ?>">

                <label for="game_title">Add a featured game</label>
                <input type="text" id="game_title" name="game_title">
                
                <button type="submit">Add</button>
            </form>

        <?php endif; ?>

        <?php foreach ($venues_by_province as $group): ?>

            <h2><?= e($group['province']) ?></h2>

            <ul class="venue-links">
                <?php foreach ($group['venues'] as $venue): ?>
                    <li><a href="/admin/venues?venue=<?= e($venue['id']) ?>"><?= e($venue['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>

        <?php endforeach; ?>

    </main>

</body>
</html>