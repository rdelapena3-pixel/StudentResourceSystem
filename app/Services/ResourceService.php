<?php

namespace App\Services;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Collection;

class ResourceService
{
    public function getAllResources(): Collection
    {
        return Resource::all();
    }

    public function getAvailableResources(): Collection
    {
        return Resource::where('quantity', '>', 0)->get();
    }

    public function getResourceById(int $id): Resource
    {
        return Resource::findOrFail($id);
    }

    public function createResource(array $data): Resource
    {
        return Resource::create($data);
    }

    public function updateResource(int $id, array $data): bool
    {
        $resource = Resource::findOrFail($id);
        return $resource->update($data);
    }

    public function deleteResource(int $id): bool
    {
        $resource = Resource::findOrFail($id);
        return $resource->delete();
    }
}
