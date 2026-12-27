
<?php

/**
 * Prints a bcrypt digest (cost 15) for a password, ready to paste into
 * database/seed.sql at line 333
 *
 * Usage:  php scripts/hash-password.php 'your-new-password'
 */

if ($argc !== 2 || $argv[1] === '') {
    fwrite(STDERR, "Usage: php scripts/hash-password.php 'your-new-password'\n");
    exit(1);
}

echo password_hash($argv[1], PASSWORD_BCRYPT, ['cost' => 15]), "\n";


