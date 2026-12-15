@extends('layouts.admin')

@section('title', 'Edit Request')

@section('content')
<style>
    .edit-panel {
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e1eee4;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(34, 75, 53, 0.04);
        color: #263b2e;
    }
    .edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e1eee4;
    }
    .edit-header h2 {
        margin: 0;
        color: #244b35;
        font-size: 20px;
    }
    .btn-back {
        padding: 8px 14px;
        background: #f0f8f1;
        color: #27834b;
        border: 1px solid #d6eee0;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        font-size: 13px;
        color: #2c4a37;
    }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d6eee0;
        border-radius: 8px;
        font-size: 13px;
        box-sizing: border-box;
    }
    .btn-submit {
        background: #27834b;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<div class="edit-panel">
    <div class="edit-header">
        <h2><i class="fa-solid fa-pen-to-square"></i> Edit Student Request (#{{ $resourceRequest->id }})</h2>
        <a href="{{ route('admin.requests.index') }}" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Cancel</a>
    </div>

    <form action="{{ route('admin.requests.update', $resourceRequest->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
            <div class="form-group">
                <label>Requester Full Name</label>
                <input type="text" name="requester_name" class="form-control" value="{{ old('requester_name', $resourceRequest->requester_name) }}" required>
            </div>

            <div class="form-group">
                <label>School ID</label>
                <input type="text" name="school_id" class="form-control" value="{{ old('school_id', $resourceRequest->school_id) }}" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $resourceRequest->address) }}" required>
            </div>

            <div class="form-group">
                <label>Organization</label>
                <select name="organization_id" class="form-control" required>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}" {{ $resourceRequest->organization_id == $org->id ? 'selected' : '' }}>
                            {{ $org->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Resource</label>
                <select name="resource_id" class="form-control" required>
                    @foreach($resources as $resource)
                        <option value="{{ $resource->id }}" {{ $resourceRequest->resource_id == $resource->id ? 'selected' : '' }}>
                            {{ $resource->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity_requested" class="form-control" value="{{ old('quantity_requested', $resourceRequest->quantity_requested) }}" min="1" required>
            </div>

            <div class="form-group">
                <label>Date Needed</label>
                <input type="date" name="date_needed" class="form-control" value="{{ old('date_needed', $resourceRequest->date_needed) }}" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Pending" {{ $resourceRequest->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ $resourceRequest->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Rejected" {{ $resourceRequest->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-save"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
