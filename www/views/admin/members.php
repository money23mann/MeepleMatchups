

<?php
/**
 * @var string $page_title
 * @var string $stylesheet
 * @var array $members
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
        <h1>Member Data</h1>

        <form method="get" action="/admin/members">

            <label for="plan">Filter By Plan:</label>

            <select id="plan" name="plan">
                <option value="">All</option>
                <option value="standard">Standard</option>
                <option value="premium">Premium</option>
            </select>

            <button type="submit">Apply</button>

        </form>

        <table>

            <thead>
                <tr>
                    <th><a href="/admin/members?sort=asc">Name ↑</a> / <a href="/admin/members?sort=desc">↓</a></th>
                    <th>Email</th>
                    <th>Cell</th>
                    <th>Plan</th>
                    <th>Enrolled</th>
                    <th>Plays</th>
                </tr>
            </thead>
            
            <tbody>

                <?php foreach ($members as $member): ?>

                    <tr>
                        <td><?= e($member['name']) ?></td>
                        <td><?= e($member['email']) ?></td>
                        <td>
                            <?php if(!isset($member['cell'])): ?>
                                <?= e('Not Provided') ?>
                            <?php else: ?>
                                <?= e($member['cell']) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= e($member['plan']) ?></td>
                        <td><?= e($member['enrolled']) ?></td>
                        <td><?= e($member['plays']) ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>
        
    </main>
</body>
</html>