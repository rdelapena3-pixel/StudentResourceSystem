<?php

namespace App\Services;

use App\Models\ResourceRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class ResourceRequestService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function getAllRequests(): Collection
    {
        return ResourceRequest::with(['organization', 'resource', 'user'])->latest()->get();
    }

    public function getApprovedRequests(): Collection
    {
        return ResourceRequest::with(['organization', 'resource'])->where('status', 'Approved')->get();
    }

    public function getUserRequests(int $userId): Collection
    {
        return ResourceRequest::with(['organization', 'resource'])
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function getRequestById(int $id): ResourceRequest
    {
        return ResourceRequest::with(['organization', 'resource', 'user', 'allocation'])->findOrFail($id);
    }

    public function getUserRequestById(int $id, int $userId): ResourceRequest
    {
        return ResourceRequest::with(['organization', 'resource', 'allocation'])
            ->where('user_id', $userId)
            ->findOrFail($id);
    }

    public function getEditableUserRequest(int $id, int $userId): ResourceRequest
    {
        return ResourceRequest::where('user_id', $userId)
            ->where('status', 'Pending')
            ->findOrFail($id);
    }

    public function createRequest(array $data, ?int $userId = null): ResourceRequest
    {
        if ($userId) {
            $data['user_id'] = $userId;
            $data['status'] = $data['status'] ?? 'Pending';
        }

        return ResourceRequest::create($data);
    }

    public function updateUserRequest(int $id, int $userId, array $data): bool
    {
        $resourceRequest = $this->getEditableUserRequest($id, $userId);
        return $resourceRequest->update($data);
    }

    public function updateAdminRequest(int $id, array $data, ?string $adminMessage = null): ResourceRequest
    {
        $resourceRequest = ResourceRequest::with('resource')->findOrFail($id);
        $oldStatus = $resourceRequest->status;

        $cleanData = Arr::except($data, ['_token', '_method', 'admin_message']);
        $resourceRequest->update($cleanData);

        if ($resourceRequest->user_id && isset($data['status']) && $oldStatus !== $data['status']) {
            $resourceName = $resourceRequest->resource->name ?? 'Resource';
            $qty = $resourceRequest->quantity_requested;

            if ($data['status'] === 'Approved') {
                $title = 'Request Approved: ' . $resourceName . ' (Qty: ' . $qty . ')';
                $message = !empty($adminMessage)
                    ? $adminMessage
                    : 'Your request for "' . $resourceName . '" (Qty: ' . $qty . ') has been approved. Please take full responsibility for the item; any loss or damage will require replacement or payment.';
            } else {
                $title = 'Request ' . $data['status'];
                $message = 'Your request for "' . $resourceName . '" (Qty: ' . $qty . ') has been ' . strtolower($data['status']) . '.';
            }

            $this->notificationService->sendNotification($resourceRequest->user_id, $title, $message);
        }

        return $resourceRequest;
    }

    public function deleteRequest(int $id): bool
    {
        return ResourceRequest::findOrFail($id)->delete();
    }

    public function deleteUserRequest(int $id, int $userId): bool
    {
        $resourceRequest = ResourceRequest::where('user_id', $userId)->findOrFail($id);
        return $resourceRequest->delete();
    }
}
