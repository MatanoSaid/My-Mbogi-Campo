<?php
$testFile = 'storage/app/public/livewire-tmp/test.txt';

file_put_contents($testFile, 'test');

echo file_exists($testFile)
    ? 'Write successful!'
    : 'Write failed!';

unlink($testFile);
?>
