@extends('layouts.admin')

@section('title', 'Messages | Admin')
@section('page_title', 'Messages')

@section('content')
@php
    $hasFilters = $search !== '' || $status;
@endphp

{{-- ============ Summary ============ --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    <span class="admin-pill"><strong>{{ $summary['total'] }}</strong> messages</span>
    <span class="admin-pill admin-pill--amber"><strong>{{ $summary['unread'] }}</strong> unread</span>
    <span class="admin-pill admin-pill--green"><strong>{{ $summary['total'] - $summary['unread'] }}</strong> read</span>
</div>

{{-- ============ Filters ============ --}}
<div class="admin-card mb-3">
    <form method="GET" action="{{ route('admin.contacts.index') }}" class="admin-filters">
        <div class="admin-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="search" value="{{ $search }}" maxlength="60" class="form-control"
                   placeholder="Search name, email, phone, subject or message" aria-label="Search messages">
        </div>

        <div>
            <label for="status" class="form-label small mb-1">Status</label>
            <select name="status" id="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="unread" @selected($status === 'unread')>Unread</option>
                <option value="read" @selected($status === 'read')>Read</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kss btn-sm"><i class="fa-solid fa-filter"></i> Filter</button>
            @if ($hasFilters)
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-kss-outline btn-sm">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- ============ Table ============ --}}
<div class="admin-card">
    @if ($messages->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fa-regular fa-envelope fs-2 mb-2 d-block"></i>
            @if ($hasFilters)
                No messages match your filters.
                <div class="mt-2"><a href="{{ route('admin.contacts.index') }}" class="btn btn-kss btn-sm">Reset filters</a></div>
            @else
                No messages yet. They appear here when someone uses the contact form.
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 24px;"></th>
                        <th>From</th>
                        <th>Subject</th>
                        <th style="min-width: 260px;">Message</th>
                        <th>Date</th>
                        <th class="text-center">Read</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $message)
                        <tr class="{{ $message->is_read ? '' : 'fw-semibold' }}">
                            <td>@unless ($message->is_read) <span class="unread-dot" title="Unread"></span> @endunless</td>
                            <td style="min-width: 170px;">
                                <a href="{{ route('admin.contacts.show', $message->id) }}">{{ $message->name }}</a>
                                <div class="small text-muted fw-normal text-break">{{ $message->email }}</div>
                            </td>
                            <td class="small">{{ $message->subject ?: '-' }}</td>
                            <td class="small text-break {{ $message->is_read ? 'text-muted' : '' }}">{{ \Illuminate\Support\Str::limit($message->message, 110) }}</td>
                            <td class="text-nowrap small text-muted fw-normal">{{ $message->created_at->format('d M Y') }}<br>{{ $message->created_at->format('h:i A') }}</td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" aria-label="Read"
                                           data-toggle-url="{{ route('admin.contacts.toggle', $message->id) }}" data-field="is_read"
                                           @checked($message->is_read)>
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.contacts.show', $message->id) }}" class="admin-icon-btn" title="Open"><i class="fa-regular fa-eye"></i></a>
                                <button type="button" class="admin-icon-btn admin-icon-btn--danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-delete-url="{{ route('admin.contacts.destroy', $message->id) }}"
                                        data-delete-name="this message"
                                        data-delete-text="The message is removed for good."><i class="fa-regular fa-trash-can"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($messages->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $messages->links() }}
            </div>
        @endif
    @endif
</div>

@include('admin.partials.confirm-delete')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush