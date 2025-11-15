<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

// Bootstrap the application to use facades
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $connection = DB::connection();
    $driver = $connection->getDriverName();
    echo "Driver: $driver\n";

    if ($driver === 'mysql') {
        $rows = DB::select('SHOW TABLES');
        foreach ($rows as $row) {
            // objects keys vary by driver; get first property
            $props = get_object_vars($row);
            echo array_shift($props) . "\n";
        }
    } else {
        // fallback: use schema manager
        $schema = $connection->getDoctrineSchemaManager();
        $tables = $schema->listTableNames();
        foreach ($tables as $t) echo $t . "\n";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
