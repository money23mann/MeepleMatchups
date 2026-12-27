<?php

/**
 * A PARTIAL: a view included from inside another view.
 *
 * @var string $page_title
 * @var string $stylesheet
 * @var string $module_script
 */
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <link rel="stylesheet" href="/styles/theme.css">
    <link rel="stylesheet" href="<?= e($stylesheet) ?>">
    <?php if(isset($module_script)): ?>
        <script type="module" src="<?= e($module_script) ?>"></script>
    <?php endif; ?>
</head>
