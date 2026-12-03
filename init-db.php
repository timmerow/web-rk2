<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

$path = $argv[1] ?? __DIR__ . '/data/shop.sqlite';
umask(0077);
if (!is_dir(dirname($path))) {
    mkdir(dirname($path), 0700, true);
}

$db = new PDO('sqlite:' . $path);
$db->exec('PRAGMA foreign_keys = ON');
$db->beginTransaction();
$db->exec(file_get_contents(__DIR__ . '/schema.sql'));
$db->commit();
echo "База данных готова.\n";
