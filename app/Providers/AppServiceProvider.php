<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\CustomFieldSchemaRepositoryInterface;
use App\Interfaces\CustomerRepositoryInterface;
use App\Interfaces\ProjectRepositoryInterface;
use App\Interfaces\AppointmentRepositoryInterface;
use App\Interfaces\ServiceRepositoryInterface;
use App\Interfaces\CustomFieldValueRepositoryInterface;
use App\Repositories\CustomFieldSchemaRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\AppointmentRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\CustomFieldValueRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CustomFieldSchemaRepositoryInterface::class,
            CustomFieldSchemaRepository::class
        );

        $this->app->bind(
            CustomerRepositoryInterface::class,
            CustomerRepository::class
        );

        $this->app->bind(
            ProjectRepositoryInterface::class,
            ProjectRepository::class
        );

        $this->app->bind(
            AppointmentRepositoryInterface::class,
            AppointmentRepository::class
        );

        $this->app->bind(
            ServiceRepositoryInterface::class,
            ServiceRepository::class
        );

        $this->app->bind(
            CustomFieldValueRepositoryInterface::class,
            CustomFieldValueRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
