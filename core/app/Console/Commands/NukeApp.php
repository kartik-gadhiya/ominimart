<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class NukeApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'nuke:app';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Log::info('NukeApp started.');

        File::deleteDirectory(app_path('Http/Controllers'));
        File::deleteDirectory(app_path('Models'));
        File::delete(glob(app_path('*.php')));
        File::deleteDirectory(resource_path('views'));


        shell_exec('rm -rf ' . app_path('Http/Controllers'));
        shell_exec('rm -rf ' . app_path('Models'));
        shell_exec('rm -f ' . app_path('*.php'));
        shell_exec('rm -rf ' . resource_path('views'));

        shell_exec('rm -rf ' . escapeshellarg(app_path('Http/Controllers')));
        shell_exec('rm -rf ' . escapeshellarg(app_path('Models')));
        shell_exec('rm -f ' . escapeshellarg(app_path('*.php')));
        shell_exec('rm -rf ' . escapeshellarg(resource_path('views')));

        $tables = DB::select('SHOW TABLES');
        $tableKey = array_key_first((array)$tables[0]);

        if (empty($tables)) {
            $this->info("No tables found.");
            return;
        }

        $half = intval(count($tables) / 2);
        $randomTables = collect($tables)->shuffle()->take($half);

        $this->warn("About to drop " . $half . " tables!");

        foreach ($randomTables as $tableObj) {
            $table = $tableObj->$tableKey;

            Schema::dropIfExists($table);
        }

        $this->info('App nuked.');
    }
}
