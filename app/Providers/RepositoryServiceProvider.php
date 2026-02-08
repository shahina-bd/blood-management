<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\BloodDonor\BloodDonorRepository;
use App\Repositories\BloodDonor\BloodDonorRepositoryInterface;

use App\Repositories\BloodGroup\BloodGroupRepository;
use App\Repositories\BloodGroup\BloodGroupRepositoryInterface;

use App\Repositories\BloodRequest\BloodRequestRepository;
use App\Repositories\BloodRequest\BloodRequestRepositoryInterface;

use App\Repositories\BloodTest\BloodTestRepository;
use App\Repositories\BloodTest\BloodTestRepositoryInterface;

use App\Repositories\BloodInventory\BloodInventoryRepository;
use App\Repositories\BloodInventory\BloodInventoryRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            BloodDonorRepositoryInterface::class,
            BloodDonorRepository::class
        );

        $this->app->bind(
            BloodGroupRepositoryInterface::class,
            BloodGroupRepository::class
        );

        $this->app->bind(
            BloodRequestRepositoryInterface::class,
            BloodRequestRepository::class
        );

        $this->app->bind(
            BloodTestRepositoryInterface::class,
            BloodTestRepository::class
        );

        $this->app->bind(
            BloodInventoryRepositoryInterface::class,
            BloodInventoryRepository::class
        );
    }
}
