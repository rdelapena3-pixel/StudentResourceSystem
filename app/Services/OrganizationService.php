<?php

namespace App\Services;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;

class OrganizationService
{
    public function getAllOrganizations(): Collection
    {
        return Organization::all();
    }

    public function getOrganizationById(int $id): Organization
    {
        return Organization::with('resourceRequests.resource')->findOrFail($id);
    }

    public function createOrganization(array $data): Organization
    {
        return Organization::create($data);
    }

    public function updateOrganization(int $id, array $data): bool
    {
        $organization = Organization::findOrFail($id);
        return $organization->update($data);
    }

    public function deleteOrganization(int $id): bool
    {
        $organization = Organization::findOrFail($id);
        return $organization->delete();
    }
}
