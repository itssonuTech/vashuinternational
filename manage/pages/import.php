<?php

declare(strict_types=1);

use Gl\Import\Importer;
use Gl\Support\Paths;

$importer = new Importer();
$selected = [];
$preview = null;
$results = null;

if (is_post()) {
    csrf_check();
    $selected = array_values(array_intersect(Importer::SOURCES, array_map('strval', (array) post('sources', []))));
    $mode = (string) post('mode', 'preview');
    if ($selected === []) {
        flash_set('error', 'Select at least one source.');
    } elseif ($mode === 'run') {
        @set_time_limit(300);
        $results = $importer->run($selected);
        flash_set('success', 'Import finished. Review the results below.');
    } else {
        @set_time_limit(120);
        $preview = $importer->preview($selected);
    }
}

$reports = glob(Paths::logs('import-*.json')) ?: [];
rsort($reports);

render('import/index', [
    'title' => 'Import',
    'active' => 'import',
    'selected' => $selected,
    'preview' => $preview,
    'results' => $results,
    'reports' => array_map('basename', array_slice($reports, 0, 10)),
]);
