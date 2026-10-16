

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
                    <th>#</th>
                    <th>Name <a href="/admin/members?sort=asc">▲</a> / <a href="/admin/members?sort=desc">▼</a></th>
                    <th>Email</th>
                    <th>Cell</th>
                    <th>Plan</th>
                    <th>Enrolled</th>
                    <th>Plays</th>
                </tr>
            </thead>
            
            <tbody>

                <?php $entry_counter = 1; ?>
                <?php foreach ($members as $member_row): ?>

                    <tr>
                        <td><?= e($entry_counter) ?></td>
                        <td><?= e($member_row['name']) ?></td>
                        <td><?= e($member_row['email']) ?></td>
                        <td>
                            <?php if(!isset($member_row['cell'])): ?>
                                <?= e('Not Provided') ?>
                            <?php else: ?>
                                <?= e($member_row['cell']) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= e($member_row['plan']) ?></td>
                        <td><?= e($member_row['enrolled_on']) ?></td>
                        <td><?= e($member_row['total_plays']) ?></td>
                    </tr>
                    <?php $entry_counter++; ?>
                <?php endforeach; ?>

            </tbody>

        </table>
        
    </main>
</body>
</html>