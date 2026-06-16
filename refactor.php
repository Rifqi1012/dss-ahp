<?php

$controllers = [
    'app/Http/Controllers/Admin/BranchController.php',
    'app/Http/Controllers/Admin/DepartmentController.php',
    'app/Http/Controllers/Admin/JabatanController.php',
    'app/Http/Controllers/Admin/EmployeeController.php',
    'app/Http/Controllers/Admin/UserController.php',
];

foreach ($controllers as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    $content = str_replace('namespace App\Http\Controllers\Hrd;', 'namespace App\Http\Controllers\Admin;', $content);
    $content = str_replace('namespace App\Http\Controllers\SuperAdmin;', 'namespace App\Http\Controllers\Admin;', $content);
    $content = str_replace("view('hrd.", "view('admin.", $content);
    $content = str_replace("view('super_admin.", "view('admin.", $content);
    
    // Prefix route with admin.
    $content = preg_replace("/route\('([^']+)'(.*?)\)/", "route('admin.$1'$2)", $content);
    $content = str_replace("route('admin.admin.", "route('admin.", $content);
    $content = str_replace("route('admin.super_admin.", "route('admin.", $content);
    
    file_put_contents($file, $content);
}

// Views
function processViews($dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && str_ends_with($file->getFilename(), '.php')) {
            $path = $file->getPathname();
            $content = file_get_contents($path);
            
            // replace route('cabang. => route('admin.cabang.
            $content = preg_replace("/route\('cabang\./", "route('admin.cabang.", $content);
            $content = preg_replace("/route\('departemen\./", "route('admin.departemen.", $content);
            $content = preg_replace("/route\('jabatan\./", "route('admin.jabatan.", $content);
            $content = preg_replace("/route\('karyawan\./", "route('admin.karyawan.", $content);
            $content = preg_replace("/route\('super_admin\./", "route('admin.", $content);
            
            file_put_contents($path, $content);
        }
    }
}

processViews('resources/views/admin');
processViews('resources/views/layouts');
