
@extends('layouts.admin')

@section('title', 'Organizations')

@section('content')

<style>
    .organizations-page {
        padding: 8px;
        color: #243b35;
    }

    .page-heading {
        background: linear-gradient(120deg, #e4f8ec, #f0f9ff);
        border: 1px solid #d6eee0;
        border-radius: 16px;
        padding: 23px 28px;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(34, 95, 65, 0.04);
    }

    .page-heading h2 {
        color: #176b45;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .page-heading p {
        color: #688078;
        font-size: 13px;
        margin: 0;
    }

    .organization-card {
        background: #fff;
        border: 1px solid #e1ebe5;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 24px;
        box-shadow: 0 5px 18px rgba(32, 72, 53, 0.04);
    }

    .section-heading,
    .organization-list-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-heading {
        margin-bottom: 22px;
    }

    .section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #e3f6e9;
        color: #21804c;
        font-size: 18px;
        flex-shrink: 0;
    }

    .section-heading h3,
    .organization-list-title h3 {
        color: #245b40;
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .section-heading p,
    .organization-list-title p {
        color: #819087;
        font-size: 12px;
        margin: 0;
    }

    .organization-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 20px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full-width,
    .form-actions {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #52675b;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        display: block;
        box-sizing: border-box;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d5e2d9;
        border-radius: 9px;
        outline: none;
        background: #f8fbf9;
        color: #243b35;
        font-size: 13px;
        font-family: inherit;
        transition: 0.2s;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #43ad70;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(67, 173, 112, 0.12);
    }

    .field-error {
        display: block;
        color: #c73535;
        font-size: 12px;
        margin-top: 6px;
    }

    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: #176b3a;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 12px 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-save:hover {
        background: #14532d;
        transform: translateY(-1px);
    }

    .btn-save:disabled {
        opacity: 0.7;
        cursor: wait;
        transform: none;
    }

    .organization-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .organization-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        background: #e1f5e8;
        color: #217348;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .organization-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .organization-table thead {
        background: #f0fbf3;
    }

    .organization-table th {
        padding: 15px 17px;
        color: #567363;
        font-size: 11px;
        font-weight: 750;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e1eee5;
    }

    .organization-table td {
        padding: 16px 17px;
        color: #53665c;
        font-size: 13px;
        border-bottom: 1px solid #edf2ee;
        vertical-align: middle;
    }

    .organization-table tbody tr:hover {
        background: #f6fbf7;
    }

    .organization-table tbody tr:last-child td {
        border-bottom: none;
    }

    .organization-name {
        display: flex;
        align-items: center;
        gap: 11px;
        color: #2d5942;
        font-weight: 700;
    }

    .organization-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #e3f6e9;
        color: #21804c;
        font-size: 15px;
    }

    .description-text {
        max-width: 300px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .muted-text {
        color: #9aa79f;
        font-style: italic;
    }

    .adviser-name {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #3f6650;
        font-weight: 650;
    }

    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 12px;
        background: #fff0ef;
        color: #c73535;
        border: 1px solid #ffdcda;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-delete:hover {
        background: #dc4545;
        color: #fff;
        border-color: #dc4545;
    }

    .empty-state {
        padding: 45px 20px !important;
        text-align: center;
        color: #839188 !important;
    }

    .empty-state i {
        display: block;
        color: #56ad76;
        font-size: 30px;
        margin-bottom: 12px;
    }

    .empty-state strong {
        display: block;
        color: #426451;
        margin-bottom: 6px;
    }

    .toast-container {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 99999;
        width: min(390px, calc(100vw - 32px));
        display: flex;
        flex-direction: column;
        gap: 12px;
        pointer-events: none;
    }

    .toast {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px;
        background: #fff;
        border: 1px solid #d8ebde;
        border-left: 5px solid #22a653;
        border-radius: 12px;
        box-shadow: 0 12px 35px rgba(25, 70, 43, 0.16);
        pointer-events: auto;
        animation: toast-in 0.35s ease forwards;
    }

    .toast.toast-error {
        border-color: #f5d4d1;
        border-left-color: #dc4545;
    }

    .toast-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e3f7e9;
        color: #21804c;
        border-radius: 50%;
        font-size: 18px;
    }

    .toast-error .toast-icon {
        background: #fff0ef;
        color: #dc4545;
    }

    .toast-body {
        flex: 1;
        min-width: 0;
    }

    .toast-body strong {
        display: block;
        color: #245b40;
        font-size: 14px;
        margin: 1px 0 5px;
    }

    .toast-error .toast-body strong {
        color: #b42318;
    }

    .toast-body p {
        color: #718078;
        font-size: 12px;
        line-height: 1.5;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .toast-close {
        background: transparent;
        border: none;
        color: #8a9990;
        cursor: pointer;
        font-size: 17px;
        padding: 0 2px;
    }

    .toast-close:hover {
        color: #374b3f;
    }

    .toast.toast-out {
        animation: toast-out 0.3s ease forwards;
    }

    @keyframes toast-in {
        from {
            opacity: 0;
            transform: translateX(25px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes toast-out {
        to {
            opacity: 0;
            transform: translateX(25px);
        }
    }

    @media (max-width: 600px) {
        .organizations-page {
            padding: 4px;
        }

        .page-heading {
            padding: 20px;
        }

        .page-heading h2 {
            font-size: 22px;
        }

        .organization-card {
            padding: 18px;
        }

        .organization-form {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .organization-form .full-width,
        .organization-form .form-actions {
            grid-column: 1;
        }

        .btn-save {
            width: 100%;
        }

        .toast-container {
            top: 14px;
            right: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .toast,
        .toast.toast-out {
            animation: none;
        }

        .btn-save,
        .btn-delete {
            transition: none;
        }
    }
</style>

<div class="organizations-page">

    <div class="page-heading">
        <h2>Organizations</h2>
        <p>Manage registered student organizations and their advisers.</p>
    </div>

    <div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="false">

        @if(session('success'))
            <div class="toast" role="status">
                <div class="toast-icon">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="toast-body">
                    <strong>Success!</strong>
                    <p>{{ session('success') }}</p>
                </div>
                <button type="button" class="toast-close" aria-label="Close notification">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="toast toast-error" role="alert">
                <div class="toast-icon">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="toast-body">
                    <strong>Something went wrong</strong>
                    <p>{{ session('error') }}</p>
                </div>
                <button type="button" class="toast-close" aria-label="Close notification">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="toast toast-error" role="alert">
                <div class="toast-icon">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="toast-body">
                    <strong>Please check your input</strong>
                    <p>{{ $errors->first() }}</p>
                </div>
                <button type="button" class="toast-close" aria-label="Close notification">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

    </div>

    <div class="organization-card">

        <div class="section-heading">
            <div class="section-icon">
                <i class="fa-solid fa-building-user"></i>
            </div>
            <div>
                <h3>Add New Organization</h3>
                <p>Enter the organization details below.</p>
            </div>
        </div>

        <form
            action="{{ route('admin.organizations.store') }}"
            method="POST"
            class="organization-form"
        >
            @csrf

            <div class="form-group">
                <label for="name">Organization Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter organization name"
                    maxlength="255"
                    required
                >
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="adviser_name">Adviser Name</label>
                <input
                    type="text"
                    id="adviser_name"
                    name="adviser_name"
                    value="{{ old('adviser_name') }}"
                    placeholder="Enter adviser name"
                    maxlength="255"
                    required
                >
                @error('adviser_name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter a short description of the organization..."
                >{{ old('description') }}</textarea>
                @error('description')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save" id="saveButton">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Organization</span>
                </button>
            </div>
        </form>

    </div>

    <div class="organization-card">

        <div class="organization-list-header">
            <div class="organization-list-title">
                <div class="section-icon">
                    <i class="fa-solid fa-building-user"></i>
                </div>
                <div>
                    <h3>Organization List</h3>
                    <p>View and manage registered organizations.</p>
                </div>
            </div>

            <span class="organization-count">
                <i class="fa-solid fa-users"></i>
                {{ $organizations->count() }}
                {{ $organizations->count() == 1 ? 'Organization' : 'Organizations' }}
            </span>
        </div>

        <div class="table-scroll">
            <table class="organization-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Organization Name</th>
                        <th>Description</th>
                        <th>Adviser</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($organizations as $org)
                        <tr>
                            <td>{{ $org->id }}</td>

                            <td>
                                <div class="organization-name">
                                    <div class="organization-avatar">
                                        <i class="fa-solid fa-building-user"></i>
                                    </div>
                                    <span>{{ $org->name }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="description-text">
                                    @if($org->description)
                                        {{ $org->description }}
                                    @else
                                        <span class="muted-text">
                                            No description provided
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="adviser-name">
                                    <i class="fa-solid fa-user-tie"></i>
                                    {{ $org->adviser_name ?: 'Not assigned' }}
                                </span>
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.organizations.destroy', $org->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this organization? This action cannot be undone.');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fa-solid fa-building-user"></i>
                                <strong>No organizations registered yet.</strong>
                                Add your first student organization using the form above.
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
        const toastContainer = document.getElementById('toastContainer');

        function closeToast(toast) {
            if (!toast || toast.classList.contains('toast-out')) {
                return;
            }

            toast.classList.add('toast-out');

            setTimeout(function () {
                toast.remove();
            }, 300);
        }

        if (toastContainer) {
            toastContainer.querySelectorAll('.toast').forEach(function (toast) {
                const closeButton = toast.querySelector('.toast-close');

                if (closeButton) {
                    closeButton.addEventListener('click', function () {
                        closeToast(toast);
                    });
                }

                setTimeout(function () {
                    closeToast(toast);
                }, 4500);
            });
        }

        const organizationForm = document.querySelector('.organization-form');
        const saveButton = document.getElementById('saveButton');

        if (organizationForm && saveButton) {
            organizationForm.addEventListener('submit', function () {
                if (!organizationForm.checkValidity()) {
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
