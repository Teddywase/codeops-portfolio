<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class CampusDoctorCommand extends Command
{
    protected $signature = 'campus:doctor';
    protected $description = 'Verify local runtime, MySQL connectivity, and configured app environment';
    public function handle(): int
    {
        $this->info('Checking Campus Course Management API environment...');
        DB::select('SELECT 1');
        $this->line('MySQL connection: OK');
        $this->line('PHP version: ' . PHP_VERSION);
        $this->line('Timezone: ' . config('app.timezone'));
        return self::SUCCESS;
    }
}