<?php

namespace App\Providers;

use App\Domain\Entities\CaseManager;
use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\Organization;
use App\Domain\Entities\OrganizationAdmin;
use App\Domain\Entities\Therapist;
use App\Domain\Entities\User;
use App\Domain\Repositories\Interfaces\CaseManagerRepositoryInterface;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use App\Domain\Entities\TimeEntry;
use App\Domain\Repositories\Interfaces\OrganizationAdminRepositoryInterface;
use App\Domain\Repositories\Interfaces\OrganizationRepositoryInterface;
use App\Domain\Repositories\Interfaces\TherapistRepositoryInterface;
use App\Domain\Repositories\Interfaces\RiskAlertRepositoryInterface;
use App\Domain\Repositories\Interfaces\RiskAssessmentRepositoryInterface;
use App\Domain\Repositories\Interfaces\TimeEntryRepositoryInterface;
use App\Domain\Repositories\Interfaces\UserRepositoryInterface;
use App\Infrastructure\Persistence\Repositories\CaseManagerRepository;
use App\Infrastructure\Persistence\Repositories\ClientRepository;
use App\Infrastructure\Persistence\Repositories\DiaryCardRepository;
use App\Infrastructure\Persistence\Repositories\OrganizationAdminRepository;
use App\Infrastructure\Persistence\Repositories\OrganizationRepository;
use App\Infrastructure\Persistence\Repositories\RiskAlertRepository;
use App\Infrastructure\Persistence\Repositories\RiskAssessmentRepository;
use App\Infrastructure\Persistence\Repositories\TherapistRepository;
use App\Infrastructure\Persistence\Repositories\TimeEntryRepository;
use App\Infrastructure\Persistence\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, function ($app) {
            return new UserRepository(new User());
        });

        $this->app->bind(TherapistRepositoryInterface::class, function ($app) {
            return new TherapistRepository(new Therapist());
        });

        $this->app->bind(ClientRepositoryInterface::class, function ($app) {
            return new ClientRepository(new Client());
        });

        $this->app->bind(DiaryCardRepositoryInterface::class, function ($app) {
            return new DiaryCardRepository(new DiaryCard());
        });

        $this->app->bind(OrganizationRepositoryInterface::class, function ($app) {
            return new OrganizationRepository(new Organization());
        });

        $this->app->bind(OrganizationAdminRepositoryInterface::class, function ($app) {
            return new OrganizationAdminRepository(new OrganizationAdmin());
        });

        $this->app->bind(CaseManagerRepositoryInterface::class, function ($app) {
            return new CaseManagerRepository(new CaseManager());
        });
        
        $this->app->bind(TimeEntryRepositoryInterface::class, function ($app) {
            return new TimeEntryRepository();
        });
        
        $this->app->bind(RiskAssessmentRepositoryInterface::class, function ($app) {
            return new RiskAssessmentRepository();
        });
        
        $this->app->bind(RiskAlertRepositoryInterface::class, function ($app) {
            return new RiskAlertRepository();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
