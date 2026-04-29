<?php
$controllersDir = __DIR__ . '/app/Http/Controllers/Admin';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($controllersDir));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $newContent = str_replace("view('admin.", "view('panel.", $content);
        if ($newContent !== $content) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Updated: " . $file->getPathname() . "\n";
        }
    }
}
echo "Done.\n";
