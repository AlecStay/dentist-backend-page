<?php

declare(strict_types=1);

namespace App\Interfaces;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

interface ServiceRepositoryInterface
{
    public function getAllServices(): Collection;

    public function getServiceById(int $id): Service;

    public function createService(array $data): Service;

    public function updateService(int $id, array $data): Service;

    public function deleteService(int $id): bool;
}
