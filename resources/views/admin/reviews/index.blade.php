@extends('layouts.admin')

@section('title', 'Reviews | Admin')
@section('page_title', 'Reviews')

@section('content')
@php
    $hasFilters = $search !== '' || $status || $rating;
@endphp

{{-- ============ Summary ============ --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    <span class="admin-pill"><strong>{{ $summary['total'] }}</strong> reviews</span>
    <span class="admin-pill admin-pill--green"><strong>{{ $summary['visible'] }}</strong> visible</span>
    <span class="admin-pill admin-pill--amber"><strong>{{ $summary['hidden'] }}</strong> hidden</span>
    <span class="admin-pill"><i class="fa-solid fa-star text-warning"></i> <strong>{{ $summary['average'] > 0 ? number_format($summary['average'], 1) : '-' }}</strong> average</span>
</div>

{{-- ============ Filters ============ --}}
<div class="admin-card mb-3">
    <form method="GET" action="{{ route('admin.reviews.index') }}" class="admin-filters">
        <div class="admin-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="search" value="{{ $search }}" maxlength="60" class="form-control"
                   placeholder="Search product, customer or review text" aria-label="Search reviews">
        </div>

        <div>
            <label for="status" class="form-label small mb-1">Visibility</label>
            <select name="status" id="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="visible" @selected($status === 'visible')>Visible</option>
                <option value="hidden" @selected($status === 'hidden')>Hidden</option>
            </select>
        </div>

        <div>
            <label for="rating" class="form-label small mb-1">Rating</label>
            <select name="rating" id="rating" class="form-select form-select-sm">
                <option value="">All</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected($rating === $i)>{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}</option>
                @endfor
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kss btn-sm"><i class="fa-solid fa-filter"></i> Filter</button>
            @if ($hasFilters)
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-kss-outline btn-sm">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- ============ Table ============ --}}
<div class="admin-card">
    <div class="admin-card-head">
        <div>
            <h3 class="admin-card-title">{{ $reviews->total() }} {{ \Illuminate\Support\Str::plural('review', $reviews->total()) }}</h3>
            <span class="admin-card-sub">Switch a review off to hide it from the shop. The product's rating is updated automatically.</span>
        </div>
    </div>

    @if ($reviews->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fa-regular fa-star fs-2 mb-2 d-block"></i>
            @if ($hasFilters)
                No reviews match your filters.
                <div class="mt-2"><a href="{{ route('admin.reviews.index') }}" class="btn btn-kss btn-sm">Reset filters</a></div>
            @else
                No reviews yet. They appear here when customers review products they received.
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th style="min-width: 260px;">Review</th>
                        <th>Date</th>
                        <th class="text-center">Visible</th>
                        <th class="text-end">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviews as $review)
                        <tr>
                            <td style="min-width: 160px;">
                                @if ($review->product)
                                    <a href="{{ route('products.show', $review->product->slug) }}#reviews" target="_blank" rel="noopener" class="fw-semibold">{{ $review->product->name }}</a>
                                @else
                                    <span class="text-muted">Deleted product</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $review->user?->name ?? 'Deleted customer' }}</div>
                                <div class="small text-muted text-break">{{ $review->user?->email }}</div>
                            </td>
                            <td class="text-nowrap">
                                <x-stars :rating="$review->rating" />
                                <div class="small fw-semibold">{{ $review->rating }}/5</div>
                            </td>
                            <td class="small text-break">
                                @if ($review->comment)
                                    {!! nl2br(e(\Illuminate\Support\Str::limit($review->comment, 220))) !!}
                                @else
                                    <span class="text-muted">No comment</span>
                                @endif
                            </td>
                            <td class="text-nowrap small text-muted">{{ $review->created_at->format('d M Y') }}<br>{{ $review->created_at->format('h:i A') }}</td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" aria-label="Visible"
                                           data-toggle-url="{{ route('admin.reviews.toggle', $review->id) }}" data-field="is_approved"
                                           @checked($review->is_approved)>
                                </div>
                            </td>
                            <td class="text-end">
                                <button type="button" class="admin-icon-btn admin-icon-btn--danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-delete-url="{{ route('admin.reviews.destroy', $review->id) }}"
                                        data-delete-name="this review"
                                        data-delete-text="The customer can write a new review afterwards. To only hide it, use the Visible switch instead."><i class="fa-regular fa-trash-can"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($reviews->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->links() }}
            </div>
        @endif
    @endif
</div>

@include('admin.partials.confirm-delete')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush