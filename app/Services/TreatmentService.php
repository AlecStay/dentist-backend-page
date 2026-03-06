<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\ServiceRepositoryInterface;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

class TreatmentService
{
    public function __construct(
        private readonly ServiceRepositoryInterface $serviceRepository
    ) {}

    public function getAllTreatments(): Collection
    {
        return $this->serviceRepository->getAllServices();
    }

    public function getTreatmentById(int $id): Service
    {
        return $this->serviceRepository->getServiceById($id);
    }

    /**
     * Aplica reglas de negocio antes de crear:
     * - El precio debe ser estrictamente mayor a 0.
     * - La duración debe ser un valor positivo.
     */
    public function createTreatment(array $data): Service
    {
        $this->validateBusinessRules($data);

        return $this->serviceRepository->createService($data);
    }

    /**
     * Aplica las mismas reglas de negocio solo sobre los campos que lleguen
     * en la actualización parcial (PATCH-friendly).
     */
    public function updateTreatment(int $id, array $data): Service
    {
        $this->validateBusinessRules($data);

        return $this->serviceRepository->updateService($id, $data);
    }

    public function deleteTreatment(int $id): bool
    {
        return $this->serviceRepository->deleteService($id);
    }

    // -------------------------------------------------------------------------
    // Reglas de negocio internas
    // -------------------------------------------------------------------------

    private function validateBusinessRules(array $data): void
    {
        if (isset($data['price']) && $data['price'] <= 0) {
            throw new InvalidArgumentException('El precio del tratamiento debe ser mayor a 0.');
        }

        if (isset($data['duration_minutes']) && $data['duration_minutes'] <= 0) {
            throw new InvalidArgumentException('La duración del tratamiento debe ser mayor a 0 minutos.');
        }
    }
}
