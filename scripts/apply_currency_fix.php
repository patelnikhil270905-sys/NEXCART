<?php
// scripts/apply_currency_fix.php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/../');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);

$repl = '<?=' . ' format_price($1) ' . '?' . '>';

$updated = 0;
foreach($files as $file) {
    $path = $file[0];
    if (strpos($path, 'vendor') !== false || strpos($path, 'currency_helper.php') !== false || strpos($path, 'apply_currency_fix.php') !== false) {
        continue;
    }
    
    $content = file_get_contents($path);
    $orig = $content;
    
    $p1 = '/(?:₹|Rs\.?|&#8377;)\s*<\?=\s*number_format\s*\(\s*(.+?)\s*(?:,\s*\d+)?\s*\)\s*\?' . '>/iu';
    $content = preg_replace($p1, $repl, $content);
    
    $p2 = '/(?:₹|Rs\.?|&#8377;)\s*<\?=\s*(.+?)\s*\?' . '>/iu';
    $content = preg_replace($p2, $repl, $content);

    $p3 = '/(?:(?:[\'"](?:₹|Rs\.?|&#8377;)[\'"]\s*\.\s*)?number_format\s*\(\s*(.+?)\s*(?:,\s*\d+)?\s*\))/iu';
    $content = preg_replace($p3, 'format_price($1)', $content);

    $p4 = '/(?:₹|Rs\.?|&#8377;)\s*<\?=\s*format_price/iu';
    $content = preg_replace($p4, '<?= format_price', $content);

    if ($orig !== $content) {
        file_put_contents($path, $content);
        $updated++;
        echo "Updated: $path" . PHP_EOL;
    }
}
echo "Total updated files: $updated" . PHP_EOL;
