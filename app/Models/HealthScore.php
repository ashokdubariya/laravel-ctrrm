<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthScore extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'health_score_history';

    protected $fillable = [
        'client_id',
        'tenant_id',
        'score',
        'previous_score',
        'calculated_by',
        'factors',
        'notes',
    ];

    protected $casts = [
        'factors' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
