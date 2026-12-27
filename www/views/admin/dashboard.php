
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
 */


// How this month compares with last month, worked out here for display only.
if ($plays_last_month == 0) {
    $trend_class = 'trend-flat';
    $trend_text = 'No plays last month to compare';
} else {
    $change = round((($plays_this_month - $plays_last_month) / $plays_last_month) * 100);

    if ($change > 0) {
        $trend_class = 'trend-up';
        $trend_text = '▲ ' . $change . '% vs last month';
    } elseif ($change < 0) {
        $trend_class = 'trend-down';
        $trend_text = '▼ ' . abs($change) . '% vs last month';
    } else {
        $trend_class = 'trend-flat';
        $trend_text = 'Same as last month';
    }
}

// Scale both plan bars against the larger average so they compare fairly.
$biggest_average = max($avg_standard, $avg_premium);

if ($biggest_average > 0) {
    $standard_pct = round(($avg_standard / $biggest_average) * 100);
    $premium_pct = round(($avg_premium / $biggest_average) * 100);
} else {
    $standard_pct = 0;
    $premium_pct = 0;
}

// Find the busiest day so its column can be highlighted.
$busiest_count = 0;

foreach ($days_of_week as $day) {
    if ($day['play_count'] > $busiest_count) {
        $busiest_count = $day['play_count'];
    }
}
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

        <?php if (isset($previous_login)): ?>
            <p class="last-login">Last login: <?= e($previous_login) ?></p>
        <?php endif; ?>

        <h2>Plays this month vs. last month</h2>
        <div class="stat-grid">
            <div class="stat-card stat-card-primary">
                <p class="stat-label">This month</p>
                <p class="stat-value"><?= e($plays_this_month) ?></p>
                <p class="trend <?= e($trend_class) ?>"><?= e($trend_text) ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Last month</p>
                <p class="stat-value"><?= e($plays_last_month) ?></p>
            </div>
        </div>

        <h2>Average plays per member (this month)</h2>
        <ul class="bar-list">
            <li class="bar-row">
                <span class="bar-label">Standard</span>
                <span class="bar-track">
                    <span class="bar-fill" style="--pct: <?= e($standard_pct) ?>"></span>
                </span>
                <span class="bar-value"><?= e(number_format($avg_standard, 1)) ?></span>
            </li>
            <li class="bar-row">
                <span class="bar-label">Premium</span>
                <span class="bar-track">
                    <span class="bar-fill bar-fill-premium" style="--pct: <?= e($premium_pct) ?>"></span>
                </span>
                <span class="bar-value"><?= e(number_format($avg_premium, 1)) ?></span>
            </li>
        </ul>

        <h2>Plays by day of week (all-time)</h2>
        <ul class="columns">
            <?php foreach ($days_of_week as $day): ?>
                <?php
                    if ($busiest_count > 0 && $day['play_count'] == $busiest_count) {
                        $column_class = 'column column-peak';
                    } else {
                        $column_class = 'column';
                    }
                ?>
                <li class="<?= e($column_class) ?>">
                    <span class="column-count"><?= e($day['play_count']) ?></span>
                    <span class="column-track">
                        <span class="column-fill" style="--pct: <?= e($day['pct']) ?>"></span>
                    </span>
                    <span class="column-day"><?= e(substr($day['day'], 0, 3)) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="chart-note">The darkest column is the busiest day.</p>

        <h2>Top 5 games this month</h2>
        <ul class="bar-list">
            <?php foreach ($top_games as $game): ?>
                <li class="bar-row">
                    <span class="bar-label"><?= e($game['title']) ?></span>
                    <span class="bar-track">
                        <span class="bar-fill" style="--pct: <?= e($game['pct']) ?>"></span>
                    </span>
                    <span class="bar-value"><?= e($game['play_count']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>