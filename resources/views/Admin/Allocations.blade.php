
@extends('layouts.admin')

@section('title', 'Allocations')

@section('content')
<style>
    .allocations-page {
        color: #263b2e;
    }

    .allocation-page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
        padding: 22px 26px;
        background: linear-gradient(120deg, #e4f8ec, #f0f9ff);
        border: 1px solid #d6eee0;
        border-radius: 14px;
    }

    .allocation-page-heading h2 {
        margin: 0 0 5px;
        color: #244b35;
        font-size: 25px;
        font-weight: 700;
    }

    .allocation-page-heading p {
        margin: 0;
        color: #718176;
        font-size: 14px;
    }

    .allocation-panel {
        margin-bottom: 24px;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e1eee4;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(34, 75, 53, 0.04);
    }

    .allocation-panel-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
    }

    .allocation-panel-heading > i {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #e8f5eb;
        color: #27834b;
        font-size: 17px;
        flex-shrink: 0;
    }

    .allocation-panel-heading h3 {
        margin: 0 0 4px;
        color: #244b35;
        font-size: 18px;
        font-weight: 700;
    }

    .allocation-panel-heading p {
        margin: 0;
        color: #829087;
        font-size: 13px;
    }

    .allocation-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .allocation-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .allocation-form-group.full-width {
        grid-column: 1 / -1;
    }

    .allocation-form-group label {
        color: #405b49;
        font-size: 13px;
        font-weight: 600;
    }

    .allocation-form-group input,
    .allocation-form-group select,
    .allocation-form-group textarea {
        box-sizing: border-box;
        width: 100%;
        min-height: 44px;
        padding: 11px 13px;
        border: 1px solid #d9e6dc;
        border-radius: 8px;
        background: #fbfdfb;
        color: #263b2e;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .allocation-form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .allocation-form-group input:focus,
    .allocation-form-group select:focus,
    .allocation-form-group textarea:focus {
        border-color: #45a866;
        box-shadow: 0 0 0 3px rgba(69, 168, 102, 0.12);
    }

    .allocation-field-error {
        color: #c0392b;
        font-size: 12px;
    }

    .allocation-form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    .btn-save-allocation {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        background: #2f9655;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.2s;
    }

    .btn-save-allocation:hover {
        background: #237b43;
        transform: translateY(-1px);
    }

    .btn-save-allocation:disabled {
        opacity: 0.7;
        cursor: wait;
        transform: none;
    }

    .allocation-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .allocation-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .allocation-table thead {
        background: #f0f8f1;
    }

    .allocation-table th {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e1eee4;
        color: #42634c;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .allocation-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #edf3ee;
        color: #53645a;
        font-size: 13px;
        vertical-align: middle;
    }

    .allocation-table tbody tr:hover {
        background: #f9fcf9;
    }

    .allocation-table tbody tr:last-child td {
        border-bottom: none;
    }

    .allocation-id {
        color: #27834b;
        font-weight: 700;
    }

    .allocation-request-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 7px;
        background: #e8f5eb;
        color: #287c45;
        font-size: 12px;
        font-weight: 700;
    }

    .allocation-date {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #53645a;
    }

    .allocation-date i {
        color: #62a875;
    }

    .allocation-remarks {
        display: inline-block;
        max-width: 240px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
    }

    .allocation-return-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #edf5ff;
        color: #37669a;
        font-size: 11px;
        font-weight: 600;
    }

    .allocation-no-return {
        color: #8a958d;
        font-size: 12px;
    }

    .btn-delete-allocation {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid #f2cecb;
        border-radius: 7px;
        background: #fff5f4;
        color: #bf3c35;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-delete-allocation:hover {
        background: #fde5e3;
    }

    .allocation-empty {
        padding: 42px 20px !important;
        text-align: center;
        white-space: normal;
    }

    .allocation-empty i {
        display: block;
        margin-bottom: 12px;
        color: #80b88e;
        font-size: 34px;
    }

    .allocation-empty strong {
        display: block;
        margin-bottom: 6px;
        color: #365440;
        font-size: 15px;
    }

    .allocation-empty span {
        color: #829087;
        font-size: 13px;
    }

    .allocation-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding: 14px 16px;
        border: 1px solid #bce4c7;
        border-radius: 9px;
        background: #eaf8ee;
        color: #236c3a;
        font-size: 14px;
    }

    .allocation-alert button {
        margin-left: auto;
        padding: 0 4px;
        border: none;
        background: transparent;
        color: inherit;
        font-size: 20px;
        cursor: pointer;
    }

    .allocation-error-alert {
        align-items: flex-start;
        border-color: #f0c7c4;
        background: #fff0ef;
        color: #a8322b;
    }

    @media (max-width: 760px) {
        .allocation-form-grid {
            grid-template-columns: 1fr;
        }

        .allocation-form-group.full-width {
            grid-column: auto;
        }

        .allocation-panel {
            padding: 17px;
        }

        .allocation-page-heading {
            padding: 20px;
        }

        .allocation-page-heading h2 {
            font-size: 22px;
        }

        .allocation-form-actions {
            justify-content: stretch;
        }

        .btn-save-allocation {
            width: 100%;
        }
    }
</style>

<div class="allocations-page">

    <div class="allocation-page-heading">
        <div>
            <h2>Resource Allocations</h2>
            <p>Record and manage resources allocated to student organizations.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="allocation-alert" id="allocationSuccessAlert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
            <button type="button" onclick="document.getElementById('allocationSuccessAlert').remove()" aria-label="Close">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="allocation-alert allocation-error-alert" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="allocation-alert allocation-error-alert" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Please check the form.</strong>
                <ul style="margin: 6px 0 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="allocation-panel">

        <div class="allocation-panel-heading">
            <i class="fa-solid fa-boxes-stacked"></i>
            <div>
                <h3>Add Allocation</h3>
                <p>Select a resource request and record the allocation details.</p>
            </div>
        </div>

        <form action="{{ route('admin.allocations.store') }}" method="POST" id="allocationForm">
            @csrf

            <div class="allocation-form-grid">

                <div class="allocation-form-group full-width">
                    <label for="resource_request_id">Resource Request</label>
                    <select id="resource_request_id" name="resource_request_id" required>
                        <option value="">Select a resource request</option>

                        @foreach($requests as $req)
                            <option
                                value="{{ $req->id }}"
                                {{ old('resource_request_id') == $req->id ? 'selected' : '' }}
                            >
                                Req #{{ $req->id }} -
                                {{ $req->organization->name ?? 'Unknown Organization' }}
                                ({{ $req->resource->name ?? 'Unknown Resource' }})
                            </option>
                        @endforeach
                    </select>

                    @error('resource_request_id')
                        <span class="allocation-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="allocation-form-group">
                    <label for="date_allocated">Date Allocated</label>
                    <input
                        type="date"
                        id="date_allocated"
                        name="date_allocated"
                        value="{{ old('date_allocated', date('Y-m-d')) }}"
                        required
                    >

                    @error('date_allocated')
                        <span class="allocation-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="allocation-form-group">
                    <label for="return_date">
                        Return Date
                        <span style="font-weight:400;color:#829087;">(Optional)</span>
                    </label>

                    <input
                        type="date"
                        id="return_date"
                        name="return_date"
                        value="{{ old('return_date') }}"
                    >

                    @error('return_date')
                        <span class="allocation-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="allocation-form-group full-width">
                    <label for="remarks">
                        Remarks
                        <span style="font-weight:400;color:#829087;">(Optional)</span>
                    </label>

                    <textarea
                        id="remarks"
                        name="remarks"
                        rows="4"
                        maxlength="1000"
                        placeholder="Enter additional notes about this allocation..."
                    >{{ old('remarks') }}</textarea>

                    @error('remarks')
                        <span class="allocation-field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="allocation-form-actions">
                <button type="submit" class="btn-save-allocation" id="saveAllocationButton">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Allocation</span>
                </button>
            </div>
        </form>
    </div>

    <div class="allocation-panel">

        <div class="allocation-panel-heading">
            <i class="fa-solid fa-list-check"></i>
            <div>
                <h3>Allocation List</h3>
                <p>Review recorded allocations and their return dates.</p>
            </div>
        </div>

        <div class="allocation-table-wrap">
            <table class="allocation-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Request ID</th>
                        <th>Allocated Date</th>
                        <th>Return Date</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($allocations as $alloc)
                        <tr>
                            <td>
                                <span class="allocation-id">#{{ $alloc->id }}</span>
                            </td>

                            <td>
                                <span class="allocation-request-badge">
                                    #{{ $alloc->resource_request_id }}
                                </span>
                            </td>

                            <td>
                                <span class="allocation-date">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $alloc->date_allocated ? \Illuminate\Support\Carbon::parse($alloc->date_allocated)->format('M d, Y') : 'N/A' }}
                                </span>
                            </td>

                            <td>
                                @if($alloc->return_date)
                                    <span class="allocation-return-badge">
                                        <i class="fa-solid fa-calendar-check"></i>
                                        {{ \Illuminate\Support\Carbon::parse($alloc->return_date)->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="allocation-no-return">No return date</span>
                                @endif
                            </td>

                            <td>
                                <span class="allocation-remarks" title="{{ $alloc->remarks }}">
                                    {{ $alloc->remarks ?: 'No remarks' }}
                                </span>
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.allocations.destroy', $alloc->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this allocation?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete-allocation">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="allocation-empty">
                                <i class="fa-solid fa-box-open"></i>
                                <strong>No allocations yet</strong>
                                <span>Choose a resource request above to record your first allocation.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const allocationForm = document.getElementById('allocationForm');
        const saveButton = document.getElementById('saveAllocationButton');
        const returnDateInput = document.getElementById('return_date');
        const allocatedDateInput = document.getElementById('date_allocated');

        if (allocatedDateInput && returnDateInput) {
            allocatedDateInput.addEventListener('change', function () {
                returnDateInput.min = this.value;

                if (returnDateInput.value && returnDateInput.value < this.value) {
                    returnDateInput.value = '';
                }
            });

            returnDateInput.min = allocatedDateInput.value;
        }

        if (allocationForm && saveButton) {
            allocationForm.addEventListener('submit', function (event) {
                if (!allocationForm.checkValidity()) {
                    return;
                }

                if (
                    returnDateInput.value &&
                    allocatedDateInput.value &&
                    returnDateInput.value < allocatedDateInput.value
                ) {
                    event.preventDefault();
                    alert('The return date cannot be earlier than the allocation date.');
                    return;
                }

                saveButton.disabled = true;
                saveButton.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin"></i>' +
                    '<span>Saving...</span>';
            });
        }
    });
</script>
@endsection
