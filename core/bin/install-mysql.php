<?php

declare(strict_types=1);

/**
 * One-shot: create the vashuinternational MySQL schema and copy JSON content into it.
 * Usage: C:\xampp\php\php.exe core/bin/install-mysql.php
 */

require dirname(__DIR__) . '/bootstrap.php';

use Gl\Import\MysqlMigrator;
use Gl\Import\SchemaInstaller;

fwrite(STDOUT, "Creating database and tables...\n");
SchemaInstaller::apply();
fwrite(STDOUT, "Migrating JSON → MySQL...\n");
$counts = (new MysqlMigrator())->run();
foreach ($counts as $k => $v) {
    fwrite(STDOUT, sprintf("  %-10s %d\n", $k, $v));
}
fwrite(STDOUT, "Table counts:\n");
foreach (MysqlMigrator::tableCounts() as $table => $n) {
    fwrite(STDOUT, sprintf("  %-16s %d\n", $table, $n));
}
fwrite(STDOUT, "Done.\n");
