<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    protected $table = 'resources';

    protected $fillable = [
        'name',
        'description',
        'quantity',
        'status',
    ];

    public function resourceRequests()
    {
        return $this->hasMany(ResourceRequest::class);
    }

    public function allocations()
    {
        return $this->hasMany(Allocation::class);
    }
}
