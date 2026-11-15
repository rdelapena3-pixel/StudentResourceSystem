<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'resource_id',
        'quantity_requested',
        'date_needed',
        'status',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function allocation()
    {
        return $this->hasOne(Allocation::class);
    }
}
