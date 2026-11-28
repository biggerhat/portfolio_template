<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupPortfolio extends Command
{
    protected $signature = 'portfolio:backup {--keep=10 : How many backups to keep}';

    protected $description = 'Zip the SQLite database and uploaded images into storage/app/backups';

    public function handle(): int
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);
        $file = $dir.'/portfolio-'.now()->format('Y-m-d_His').'.zip';

        $zip = new \ZipArchive;
        if ($zip->open($file, \ZipArchive::CREATE) !== true) {
            $this->error('Could not create zip.');

            return self::FAILURE;
        }

        $db = config('database.connections.sqlite.database');
        if ($db && is_file($db)) {
            $zip->addFile($db, 'database.sqlite');
        }

        $uploads = storage_path('app/public');
        if (is_dir($uploads)) {
            foreach (File::allFiles($uploads) as $f) {
                if ($f->getFilename() !== '.gitignore') {
                    $zip->addFile($f->getRealPath(), 'uploads/'.$f->getRelativePathname());
                }
            }
        }
        $zip->close();

        // prune old backups
        $old = collect(File::files($dir))->sortByDesc(fn ($f) => $f->getMTime())->slice((int) $this->option('keep'));
        $old->each(fn ($f) => File::delete($f->getRealPath()));

        $this->line($file);

        return self::SUCCESS;
    }
}
