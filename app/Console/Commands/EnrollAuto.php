<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutoEnrollService;

class EnrollAuto extends Command
{
    protected $signature = 'enroll:auto {--department= : The department ID} {--year= : The year ID (optional)} {--batch= : The batch ID (optional)}';
    protected $description = 'Auto-enroll students into their department subjects';

    public function handle(AutoEnrollService $service)
    {
        $departmentId = $this->option('department');
        $yearId = $this->option('year');
        $batchId = $this->option('batch');

        if (!$departmentId) {
            $this->error('Department ID is required.');
            return 1;
        }

        $count = $service->enrollByDepartment($departmentId, $yearId, $batchId);

        $this->info("Successfully enrolled students in $count subject instances.");
        return 0;
    }
}
