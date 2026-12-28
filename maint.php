<?php

use CodeIgniter\Boot;
use CodeIgniter\Database\Seeder;
use Config\Paths;

define('FCPATH', __DIR__ . '/public' . DIRECTORY_SEPARATOR);

if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}

require FCPATH . '../app/Config/Paths.php';

$paths = new Paths();
require $paths->systemDirectory . '/Boot.php';

$app = Boot::bootWorker($paths);
$db  = \Config\Database::connect();

echo 'DB driver: ' . $db->DBDriver . PHP_EOL;
echo 'Tables: ' . count($db->listTables()) . PHP_EOL;

// Wipe existing content so the seeder's guard (empty table) re-inserts the full set.
foreach (['product_videos', 'product_images', 'products'] as $t) {
    $db->query('DELETE FROM ' . $t);
}

$seeder = new Seeder(new \Config\Database(), $db);
$seeder->call('InitialSeeder');

echo 'Products: ' . $db->table('products')->countAllResults() . PHP_EOL;
echo 'Images:  ' . $db->table('product_images')->countAllResults() . PHP_EOL;
echo 'Videos:  ' . $db->table('product_videos')->countAllResults() . PHP_EOL;
echo 'Seeded OK' . PHP_EOL;
