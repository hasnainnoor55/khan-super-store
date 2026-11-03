{{-- Usage: @include('partials.auth-aside', ['emoji' => '🛒', 'heading' => '...', 'text' => '...']) --}}
<div class="auth-aside">
    <span class="auth-aside-emoji">{{ $emoji ?? '🛒' }}</span>
    <div class="position-relative">
        <h2>{{ $heading ?? 'Khan Super Store' }}</h2>
        <p class="mb-0">{{ $text ?? '' }}</p>
    </div>
    <ul class="auth-points list-unstyled position-relative mb-0">
        <li><i class="fa-solid fa-circle-check"></i> Track your orders in My Orders</li>
        <li><i class="fa-solid fa-circle-check"></i> Faster checkout with saved details</li>
        <li><i class="fa-solid fa-circle-check"></i> Save your favourite products</li>
    </ul>
</div>