<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentService extends Pivot
{
    use SoftDeletes;

    /**
     * Necesario porque la tabla pivot tiene id propio,
     * lo que habilita SoftDeletes y relaciones directas.
     */
    public $incrementing = true;

    protected $table = 'appointment_service';

    protected $fillable = [
        'appointment_id',
        'service_id',
        'price_at_time_of_service',
    ];

    protected function casts(): array
    {
        return [
            'price_at_time_of_service' => 'decimal:2',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
