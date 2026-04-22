<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportModel extends Model
{
    protected $table = 'reports';

    public $incrementing = false;
    protected $keyType   = 'string';

    protected $fillable = [
        'id',
        'officer_id',
        'title',
        'description',
        'type',
        'status',
        'closing_notes',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'closed_at'  => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(OfficerModel::class, 'officer_id');
    }
}
