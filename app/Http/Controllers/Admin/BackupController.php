<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class BackupController extends Controller
{
    public function __invoke()
    {
        Artisan::call('portfolio:backup');
        $path = trim(Artisan::output());
        abort_unless(is_file($path), 500, 'Backup failed.');

        return response()->download($path)->deleteFileAfterSend(false);
    }
}
