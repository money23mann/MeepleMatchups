

<?php
/**
 * @var string $page_title
 * @var string $stylesheet
 * @var ?string $previous_login
 * @var int $plays_this_month
 * @var int $plays_last_month
 * @var float $avg_standard
 * @var float $avg_premium
 * @var array $days_of_week
 * @var array $top_games
 * @var array $who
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
        <h1>Dashboard</h1>

        <?php if(isset($previous_login)): ?>
            <p>Last login: <?= e($previous_login) ?></p>
        <?php endif; ?>

        <h2>Plays this month vs. last month</h2>
        <p>This month: <?= e($plays_this_month) ?></p>
        <p>Last month: <?= e($plays_last_month) ?></p>

        <h2>Average plays per member (this month)</h2>
        <p>Standard: <?= e(number_format($avg_standard, 1)) ?></p>
        <p>Premium: <?= e(number_format($avg_premium, 1)) ?></p>

        <h2>Plays by day of week (all-time)</h2>
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Plays</th>
                    <th>Chart</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($days_of_week as $day): ?>
                    <tr>
                        <td><?= e($day['day']) ?></td>
                        <td><?= e($day['play_count']) ?></td>
                        <td>
                            <span class="bar-track">
                                <span class="bar-fill" style="--pct: <?= e($day['pct']) ?>"></span>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Top 5 games this month</h2>
        <table>
            
            <thead>
                <tr>
                    <th>Game</th>
                    <th>Plays</th>
                    <th>Chart</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($top_games as $game): ?>
                    <tr>
                        <td><?= e($game['title']) ?></td>
                        <td><?= e($game['play_count']) ?></td>
                        <td>
                            <span class="bar-track">
                                <span class="bar-fill" style="--pct: <?= e($game['pct']) ?>"></span>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>