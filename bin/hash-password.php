<?php

declare(strict_types=1);

// Usage: php bin/hash-password.php            (prompts, input hidden)
//        php bin/hash-password.php --write    (also writes config.php)

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

fwrite(STDOUT, 'Admin password (min 10 chars): ');
system('stty -echo 2>/dev/null');
$password = trim((string) fgets(STDIN));
system('stty echo 2>/dev/null');
fwrite(STDOUT, PHP_EOL);

if (strlen($password) < 10) {
    fwrite(STDERR, "Password too short.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

if (in_array('--write', $argv, true)) {
    $target = __DIR__ . '/../config.php';
    $php = "<?php\n\nreturn [\n    'admin_user' => 'admin',\n    'admin_password_hash' => " . var_export($hash, true) . ",\n];\n";
    file_put_contents($target, $php);
    chmod($target, 0600);
    fwrite(STDOUT, "Written config.php (user: admin).\n");
} else {
    fwrite(STDOUT, $hash . PHP_EOL);
}
