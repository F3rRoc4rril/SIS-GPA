<?php
$viewsDir = __DIR__ . '/resources/views/admin';

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsDir));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $newContent = $content;
        
        $newContent = str_replace("route('admin.users.", "route('admin.security.users.", $newContent);
        $newContent = str_replace("route('admin.roles.", "route('admin.security.roles.", $newContent);
        $newContent = str_replace("route('admin.teachers.", "route('admin.academic.teachers.", $newContent);
        $newContent = str_replace("route('admin.students.", "route('admin.academic.students.", $newContent);
        $newContent = str_replace("route('admin.parents.", "route('admin.academic.parents.", $newContent);
        
        if ($newContent !== $content) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Updated: " . $file->getPathname() . "\n";
        }
    }
}

$controllersDir = __DIR__ . '/app/Http/Controllers/Admin';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($controllersDir));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $newContent = $content;
        
        $newContent = str_replace("route('admin.users.", "route('admin.security.users.", $newContent);
        $newContent = str_replace("route('admin.roles.", "route('admin.security.roles.", $newContent);
        $newContent = str_replace("route('admin.teachers.", "route('admin.academic.teachers.", $newContent);
        $newContent = str_replace("route('admin.students.", "route('admin.academic.students.", $newContent);
        $newContent = str_replace("route('admin.parents.", "route('admin.academic.parents.", $newContent);
        
        if ($newContent !== $content) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Updated: " . $file->getPathname() . "\n";
        }
    }
}
echo "Done.\n";
