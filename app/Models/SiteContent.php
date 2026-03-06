<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiteContent extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'content_key',
        'content_value',
        'content_type',
    ];

    /** Último administrador que modificó este contenido */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
