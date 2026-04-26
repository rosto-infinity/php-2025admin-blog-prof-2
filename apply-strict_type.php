<?php


// php apply_strict_types.php && rm apply_strict_types.php


$directory = new RecursiveDirectoryIterator(__DIR__);
$iterator = new RecursiveIteratorIterator($directory);
$regex = new RegexIterator($iterator, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);

$excludeDirs = ['vendor']; // exclude vendor dir

foreach ($regex as $file) {
    $filePath = $file[0];
    
    // Skip excluded directories
    $skip = false;
    foreach ($excludeDirs as $dir) {
        if (strpos($filePath, __DIR__ . '/' . $dir) === 0) {
            $skip = true;
            break;
        }
    }
    
    if ($skip) {
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Check if it's already there
    if (strpos($content, 'declare(strict_types') === false) {
        // Insert right after <?php
        $newContent = preg_replace('/<\?php(\r?\n|\s+)/', "<?php\n\ndeclare(strict_types=1);\n\n", $content, 1, $count);
        if ($count > 0 && $newContent !== null) {
            file_put_contents($filePath, $newContent);
            echo "Updated: $filePath\n";
        }
    }
}
echo "Done.\n";
