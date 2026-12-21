<?php
$testFile = "/var/www/test_write.txt";
$content = "Testing file write permissions";

if (file_put_contents($testFile, $content) !== strlen($content)) {
    fwrite(STDERR, "Failed to write $testFile\n");
    exit(1);
}

$matches = file_get_contents($testFile) === $content;
if (!unlink($testFile) || !$matches) {
    fwrite(STDERR, "Failed to read or remove $testFile\n");
    exit(1);
}

echo "File write test successful!\n";
