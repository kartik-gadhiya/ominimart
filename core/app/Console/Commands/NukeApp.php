<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;


class NukeApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:nuke-app';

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
        File::deleteDirectory(app_path('Http/Controllers'));
        File::deleteDirectory(app_path('Models'));
        File::delete(glob(app_path('*.php')));
        File::deleteDirectory(resource_path('views'));

        $this->info('App nuked.');
    }

}
