@extends('layouts.admin')

@section('title', 'Resources')

@section('content')

<style>
    .resource-page {
        padding: 8px;
        color: #243b35;
    }

    .resource-card {
        background: #fff;
        border: 1px solid #dfece4;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 5px 18px rgba(32, 72, 53, 0.045);
    }

    .resource-card h3 {
        color: #176b45;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 20px;
    }

    .resource-form .form-group {
        margin-bottom: 18px;
    }

    .resource-form label {
        display: block;
        color: #456052;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .resource-form input,
    .resource-form select,
    .resource-form textarea {
        box-sizing: border-box;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cfdfd5;
        border-radius: 9px;
        background: #f8fbf9;
        color: #243b35;
        font-size: 14px;
        outline: none;
        transition: 0.2s ease;
    }

    .resource-form input:focus,
    .resource-form select:focus,
    .resource-form textarea:focus {
        border-color: #22a45a;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(34, 164, 90, 0.12);
    }

    .resource-form textarea {
        min-height: 100px;
        resize: vertical;
    }

    .save-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #176b3a;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 12px 22px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .save-button:hover {
        background: #12552e;
        transform: translateY(-1px);
    }

    .save-button:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .resource-count {
        display: inline-block;
        background: #e2f6e9;
        color: #217348;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .resource-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .resource-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .resource-table thead {
        background: #effaf2;
    }

    .resource-table th {
        padding: 15px;
        text-align: left;
        color: #37634a;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid #e0eee4;
    }

    .resource-table td {
        padding: 16px 15px;
        color: #52665a;
        font-size: 13px;
        border-bottom: 1px solid #edf2ee;
        vertical-align: middle;
    }

    .resource-table tbody tr:hover {
        background: #f7fcf8;
    }

    .resource-table tbody tr:last-child td {
        border-bottom: none;
    }

    .resource-name {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #245b40;
        font-weight: 700;
    }

    .resource-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #e1f5e8;
        color: #21804c;
        font-size: 15px;
    }

    .quantity-badge {
        display: inline-block;
        min-width: 36px;
        padding: 6px 10px;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563a6;
        font-weight: 700;
        text-align: center;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-available {
        background: #dcfce7;
        color: #166534;
    }

    .status-unavailable {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-other {
        background: #f1f5f9;
        color: #475569;
    }

    .delete-button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border: none;
        border-radius: 7px;
        background: #fee7e7;
        color: #c53030;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .delete-button:hover {
        background: #dc2626;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 35px 15px !important;
        color: #829189 !important;
    }

    .alert-message {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 15px 18px;
        margin-bottom: 22px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        animation: slideDown 0.3s ease;
    }

    .alert-message > i {
        margin-top: 2px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .validation-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .field-error {
        border-color: #ef4444 !important;
    }

    .alert-close {
        margin-left: auto;
        border: none;
        background: transparent;
        color: inherit;
        font-size: 20px;
        cursor: pointer;
    }

    /* Summary Cards */

    .resource-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 105px;
        box-sizing: border-box;
        padding: 20px;
        border: 1px solid transparent;
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 70, 50, 0.06);
    }

    .summary-card.total {
        background: #eff9f1;
        border-color: #d6efdc;
    }

    .summary-card.available {
        background: #edf7ff;
        border-color: #d4eaff;
    }

    .summary-card::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -24px;
        bottom: -35px;
        border-radius: 50%;
        pointer-events: none;
    }

    .summary-card.total::after {
        background: rgba(177, 226, 188, 0.15);
    }

    .summary-card.available::after {
        background: rgba(160, 211, 247, 0.16);
    }

    .summary-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 14px;
        font-size: 20px;
    }

    .summary-card.total .summary-icon {
        background: #dcf2e2;
        color: #21804c;
    }

    .summary-card.available .summary-icon {
        background: #dceefe;
        color: #2879a6;
    }

    .summary-info {
        position: relative;
        z-index: 1;
    }

    .summary-label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .summary-card.total .summary-label,
    .summary-card.available .summary-label {
        color: #718278;
    }

    .summary-value {
        font-size: 27px;
        line-height: 1.1;
        font-weight: 800;
    }

    .summary-card.total .summary-value {
        color: #26734a;
    }

    .summary-card.available .summary-value {
        color: #2d739b;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 600px) {
        .resource-page {
            padding: 2px;
        }

        .resource-card {
            padding: 18px;
        }

        .resource-card h3 {
            font-size: 16px;
        }

        .resource-summary {
            grid-template-columns: 1fr;
        }

        .summary-card {
            min-height: 100px;
            padding: 18px;
        }

        .save-button {
            width: 100%;
        }
    }
</style>

<div class="resource-page">

    @if (session('success'))
        <div class="alert-message alert-success auto-dismiss">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="alert-close"
                onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert-message alert-error auto-dismiss">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="alert-close"
                onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-message alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>

            <div>
                <strong>Please check the following:</strong>

                <ul style="margin: 6px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <button type="button" class="alert-close"
                onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    <div class="resource-summary">

        <div class="summary-card total">
            <div class="summary-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div class="summary-info">
                <div class="summary-label">Total Resource Types</div>
                <div class="summary-value">
                    {{ $resources->count() }}
                </div>
            </div>
        </div>

        <div class="summary-card available">
            <div class="summary-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div class="summary-info">
                <div class="summary-label">Available Resources</div>
                <div class="summary-value">
                    {{ $resources->where('status', 'Available')->count() }}
                </div>
            </div>
        </div>

    </div>

    <div class="resource-card">

        <h3>
            <i class="fa-solid fa-boxes-stacked"></i>
            Add New Resource
        </h3>

        <form
            action="{{ route('admin.resources.store') }}"
            method="POST"
            class="resource-form"
            id="resource-form"
        >
            @csrf

            <div class="form-group">
                <label for="name">Resource Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter resource name"
                    maxlength="255"
                    class="@error('name') field-error @enderror"
                    required
                >

                @error('name')
                    <div class="validation-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter resource description (optional)"
                    class="@error('description') field-error @enderror"
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="validation-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    value="{{ old('quantity', 1) }}"
                    min="0"
                    step="1"
                    placeholder="Enter quantity"
                    class="@error('quantity') field-error @enderror"
                    required
                >

                @error('quantity')
                    <div class="validation-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>

                <select
                    id="status"
                    name="status"
                    class="@error('status') field-error @enderror"
                    required
                >
                    <option value="Available"
                        {{ old('status', 'Available') == 'Available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="Unavailable"
                        {{ old('status') == 'Unavailable' ? 'selected' : '' }}>
                        Unavailable
                    </option>
                </select>

                @error('status')
                    <div class="validation-error">{{ $message }}</div>
                @enderror
            </div>

            <button
                type="submit"
                class="save-button"
                id="save-resource-button"
            >
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Save Resource</span>
            </button>
        </form>
    </div>

    <div class="resource-card">

        <div style="display:flex; justify-content:space-between;
            align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">

            <h3 style="margin:0;">
                <i class="fa-solid fa-list"></i>
                Resource List
            </h3>

            <span class="resource-count">
                {{ $resources->count() }}
                {{ $resources->count() == 1 ? 'Resource' : 'Resources' }}
            </span>
        </div>

        <div class="resource-table-wrapper">
            <table class="resource-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Resource Name</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($resources as $res)

                        @php
                            $currentStatus = strtolower($res->status ?? '');

                            if ($currentStatus === 'available') {
                                $statusClass = 'status-available';
                            } elseif ($currentStatus === 'unavailable') {
                                $statusClass = 'status-unavailable';
                            } else {
                                $statusClass = 'status-other';
                            }
                        @endphp

                        <tr>
                            <td>{{ $res->id }}</td>

                            <td>
                                <div class="resource-name">
                                    <div class="resource-avatar">
                                        <i class="fa-solid fa-box"></i>
                                    </div>

                                    <span>{{ $res->name }}</span>
                                </div>
                            </td>

                            <td>
                                {{ $res->description ?: 'No description provided' }}
                            </td>

                            <td>
                                <span class="quantity-badge">
                                    {{ $res->quantity }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    <i class="fa-solid fa-circle"
                                        style="font-size:7px;"></i>
                                    {{ $res->status }}
                                </span>
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.resources.destroy', $res->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this resource?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-button">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fa-solid fa-box-open"
                                    style="font-size:30px; display:block;
                                    margin-bottom:12px; color:#9bb9a5;"></i>

                                <strong>No resources added yet.</strong>

                                <div style="margin-top:7px;">
                                    Add a new resource using the form above.
                                </div>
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
        document.querySelectorAll('.auto-dismiss').forEach(function (message) {
            setTimeout(function () {
                message.style.transition = 'opacity 0.4s ease';
                message.style.opacity = '0';

                setTimeout(function () {
                    message.remove();
                }, 400);
            }, 3500);
        });

        const form = document.getElementById('resource-form');
        const button = document.getElementById('save-resource-button');

        if (form && button) {
            form.addEventListener('submit', function () {
                if (!form.checkValidity()) {
                    return;
                }

                button.disabled = true;
                button.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin"></i><span>Saving...</span>';
            });
        }
    });
</script>

@endsection
