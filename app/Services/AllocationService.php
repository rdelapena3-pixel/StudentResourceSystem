<?php

namespace App\Services;

use App\Models\Allocation;
use App\Models\ResourceRequest;
use Illuminate\Database\Eloquent\Collection;

class AllocationService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function getAllAllocations(): Collection
    {
        return Allocation::with(['resourceRequest.organization', 'resourceRequest.resource'])->get();
    }

    public function getUserAllocations(int $userId): Collection
    {
        return Allocation::with(['resourceRequest.resource', 'resourceRequest.organization'])
            ->whereHas('resourceRequest', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->get();
    }

    public function getAllocationById(int $id): Allocation
    {
        return Allocation::with(['resourceRequest.organization', 'resourceRequest.resource'])->findOrFail($id);
    }

    public function createAllocation(array $data): Allocation
    {
        $allocation = Allocation::create($data);

        $resourceRequest = ResourceRequest::with('resource')->find($data['resource_request_id']);
        if ($resourceRequest && $resourceRequest->user_id) {
            $resourceName = $resourceRequest->resource->name ?? 'Resource';
            $returnInfo = !empty($data['return_date']) ? ' Return date: ' . $data['return_date'] : '';

            $this->notificationService->sendNotification(
                $resourceRequest->user_id,
                'Resource Allocated',
                'Your requested "' . $resourceName . '" has been allocated on ' . $data['date_allocated'] . '.' . $returnInfo
            );
        }

        return $allocation;
    }

    public function updateAllocation(int $id, array $data): bool
    {
        $allocation = Allocation::findOrFail($id);
        return $allocation->update($data);
    }

    public function deleteAllocation(int $id): bool
    {
        return Allocation::findOrFail($id)->delete();
    }
}
