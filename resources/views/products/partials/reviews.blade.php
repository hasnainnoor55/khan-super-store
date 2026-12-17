@php
    $count = (int) $product->reviews_count;
    $average = (float) $product->rating_avg;
    $user = auth()->user();
    $distributionTotal = max(1, array_sum($distribution));

    // "Bilal Khan" -> "Bilal K."  (we never show a full name publicly)
    $displayName = function (?string $name): string {
        $parts = preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: ['Customer'];

        return $parts[0] . (count($parts) > 1 ? ' ' . mb_strtoupper(mb_substr(end($parts), 0, 1)) . '.' : '');
    };
@endphp

<section class="container pb-5" id="reviews">
    <div class="mb-4" data-reveal="slide-up">
        <span class="section-eyebrow">Customer feedback</span>
        <h2 class="section-title mb-0">Reviews &amp; Ratings</h2>
    </div>

    <div class="row g-4">

        {{-- ============ Summary ============ --}}
        <div class="col-lg-4" data-reveal="slide-up">
            <div class="kss-card review-summary">
                @if ($count > 0)
                    <div class="review-big">{{ number_format($average, 1) }}</div>
                    <x-stars :rating="$average" class="review-big-stars" />
                    <p class="text-muted small mt-1 mb-3">Based on {{ $count }} {{ \Illuminate\Support\Str::plural('review', $count) }}</p>

                    @for ($star = 5; $star >= 1; $star--)
                       @php
    $number = (int) ($distribution[$star] ?? 0);
@endphp
                        <div class="review-bar">
                            <span>{{ $star }} <i class="fa-solid fa-star"></i></span>
                            <div class="progress" role="progressbar" aria-label="{{ $star }} star reviews" style="height: 8px;">
                                <div class="progress-bar" style="width: {{ round($number / $distributionTotal * 100) }}%"></div>
                            </div>
                            <small>{{ $number }}</small>
                        </div>
                    @endfor
                @else
                    <div class="display-4 mb-2">⭐</div>
                    <h3 class="h6 mb-1">No reviews yet</h3>
                    <p class="text-muted small mb-0">Be the first to share your experience with this product.</p>
                @endif
            </div>
        </div>

        {{-- ============ Form + list ============ --}}
        <div class="col-lg-8">

            {{-- Write / edit a review --}}
            <div class="kss-card review-form-card" id="review-form" data-reveal="slide-up">
                @guest
                    <h3 class="h6 mb-1">Share your experience</h3>
                    <p class="text-muted small mb-3">Log in to write a review for this product.</p>
                    <a href="{{ route('login') }}" class="btn btn-kss btn-sm">Log in</a>
                @else
                    @if ($canReview)
                        <h3 class="h6 mb-1">{{ $mine ? 'Update your review' : 'Write a review' }}</h3>
                        <p class="text-muted small mb-3">You received this product, so your review will show a <strong>Verified purchase</strong> badge.</p>

                        @if ($mine && ! $mine->is_approved)
                            <div class="alert alert-warning py-2 small">Your review is currently hidden by the store.</div>
                        @endif

                        <form method="POST" action="{{ route('reviews.save', $product->slug) }}">
                            @csrf

                            <div class="d-flex flex-wrap align-items-center gap-3 mb-1">
                                <div class="star-input" role="radiogroup" aria-label="Your rating">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" @checked((int) old('rating', $mine?->rating) === $i) required>
                                        <label for="star{{ $i }}" title="{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}"><i class="fa-solid fa-star"></i></label>
                                    @endfor
                                </div>
                                <strong class="text-warning-emphasis" id="starText"></strong>
                            </div>
                            @error('rating') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                            <label for="comment" class="form-label small fw-semibold mt-2">Your review <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea name="comment" id="comment" rows="4" maxlength="1000"
                                      class="form-control @error('comment') is-invalid @enderror"
                                      placeholder="What did you like or dislike? How was the quality?">{{ old('comment', $mine?->comment) }}</textarea>
                            @error('comment') <div class="invalid-feedback">{{ $message }}</div> @enderror

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button type="submit" class="btn btn-kss btn-sm"><i class="fa-solid fa-paper-plane"></i> {{ $mine ? 'Update review' : 'Post review' }}</button>
                            </div>
                        </form>

                        @if ($mine)
                            <form method="POST" action="{{ route('reviews.destroy', $product->slug) }}" class="mt-2"
                                  onsubmit="return confirm('Delete your review?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0"><i class="fa-regular fa-trash-can"></i> Delete my review</button>
                            </form>
                        @endif
                    @else
                        <h3 class="h6 mb-1">Share your experience</h3>
                        <p class="text-muted small mb-0">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Reviews can be written by customers whose order for this product has been delivered.
                        </p>
                    @endif
                @endguest
            </div>

            {{-- Reviews --}}
            <div class="mt-4">
                @forelse ($reviews as $review)
                    @php
                        $own = $user && $review->user_id === $user->id;
                        $edited = $review->updated_at->gt($review->created_at->copy()->addMinute());
                    @endphp
                    <article class="review-item" data-reveal="slide-up">
                        <span class="review-avatar">{{ mb_strtoupper(mb_substr($review->user?->name ?? 'C', 0, 1)) }}</span>

                        <div class="review-body">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <strong>{{ $displayName($review->user?->name) }}</strong>
                                <span class="verified-badge"><i class="fa-solid fa-circle-check"></i> Verified purchase</span>
                                @if ($own) <span class="badge text-bg-light border">Your review</span> @endif
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                <x-stars :rating="$review->rating" />
                                <small class="text-muted">{{ $review->created_at->format('d M Y') }}@if ($edited) &middot; edited @endif</small>
                            </div>

                            @if ($review->comment)
                                <p class="review-text">{!! nl2br(e($review->comment)) !!}</p>
                            @endif
                        </div>
                    </article>
                @empty
                    @if ($count === 0)
                        <p class="text-muted mb-0">No reviews yet.</p>
                    @endif
                @endforelse

                @if ($reviews->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $reviews->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    (() => {
        const names = { 1: 'Poor', 2: 'Fair', 3: 'Good', 4: 'Very good', 5: 'Excellent' };
        const text = document.getElementById('starText');
        const inputs = document.querySelectorAll('.star-input input');
        if (!text || !inputs.length) return;

        const show = (input) => { text.textContent = input ? names[input.value] : ''; };
        inputs.forEach((input) => input.addEventListener('change', () => show(input)));
        show(document.querySelector('.star-input input:checked'));
    })();
</script>
@endpush