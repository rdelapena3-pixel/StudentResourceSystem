<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'organization_id',
        'resource_id',
        'requester_name',
        'address',
        'school_id',
        'quantity_requested',
        'date_needed',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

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
