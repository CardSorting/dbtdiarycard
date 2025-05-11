<?php

namespace App\Providers;

use App\Domain\Repositories\Interfaces\AttendanceRecordRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClassInstanceRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClassScheduleRepositoryInterface;
use App\Domain\Services\AttendanceServiceInterface;
use App\Domain\Services\ClassSchedulingServiceInterface;
use App\Infrastructure\Persistence\Repositories\AttendanceRecordRepository;
use App\Infrastructure\Persistence\Repositories\ClassInstanceRepository;
use App\Infrastructure\Persistence\Repositories\ClassScheduleRepository;
use App\Infrastructure\Services\AttendanceService;
use App\Infrastructure\Services\ClassSchedulingService;
use Illuminate\Support\ServiceProvider;

class ClassSchedulingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register repositories
        $this->app->bind(
            ClassScheduleRepositoryInterface::class,
            ClassScheduleRepository::class
        );

        $this->app->bind(
            ClassInstanceRepositoryInterface::class, 
            ClassInstanceRepository::class
        );

        $this->app->bind(
            AttendanceRecordRepositoryInterface::class,
            AttendanceRecordRepository::class
        );

        // Register services
        $this->app->bind(
            ClassSchedulingServiceInterface::class,
            ClassSchedulingService::class
        );

        $this->app->bind(
            AttendanceServiceInterface::class,
            AttendanceService::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
