@extends('layouts.student')

@section('title', 'Allocated Resources - Student Resource Management System')

@section('content')

    <div class="header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: #ffffff; padding: 20px 30px; border-radius: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);">
        <h1 style="font-size: 22px; color: #166534;">My Allocated Resources</h1>
    </div>

    <div class="card" style="background: #ffffff; padding: 30px; border-radius: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); margin-bottom: 30px;">
        <h3 style="font-size: 18px; color: #166534; margin-bottom: 20px;">Approved & Released Items</h3>

        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr>
                    <th style="padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; background-color: #f8fafc; color: #166534; font-weight: 600;">Allocation ID</th>
                    <th style="padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; background-color: #f8fafc; color: #166534; font-weight: 600;">Resource Name</th>
                    <th style="padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; background-color: #f8fafc; color: #166534; font-weight: 600;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myAllocations as $alloc)
                <tr>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 14px;">{{ $alloc->id }}</td>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 14px;">{{ $alloc->resourceRequest->resource->name ?? 'N/A' }}</td>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 14px;">
                        <span style="background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Allocated / Released</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; padding: 30px; color: #64748b;">No allocated resources found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
