<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\ServiceRepositoryInterface;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ServiceRepository implements ServiceRepositoryInterface
{
    public function __construct(
        private readonly Service $model
    ) {}

    public function getAllServices(): Collection
    {
        return $this->model->orderBy('name')->get();
    }

    public function getServiceById(int $id): Service
    {
        return $this->model->findOrFail($id);
    }

    public function createService(array $data): Service
    {
        return $this->model->create($data);
    }

    public function updateService(int $id, array $data): Service
    {
        $service = $this->model->findOrFail($id);
        $service->update($data);

        return $service->fresh();
    }

    public function deleteService(int $id): bool
    {
        $service = $this->model->findOrFail($id);

        return (bool) $service->delete();
    }
}
