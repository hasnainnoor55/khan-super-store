@extends('layouts.admin')

@section('title', 'Message from ' . $contact->name . ' | Admin')
@section('page_title', 'Message')

@section('content')
@php
    $reSubject = 'Re: ' . ($contact->subject ?: 'Your message to Khan Super Store');
    $mailBody = "Assalam o Alaikum {$contact->name},\n\nThank you for contacting Khan Super Store.\n\n\n---\nYour message:\n" . $contact->message;
    $mailto = 'mailto:' . $contact->email . '?subject=' . rawurlencode($reSubject) . '&body=' . rawurlencode($mailBody);

    $whatsapp = null;
    if ($number = \App\Support\WhatsApp::normalizePhone($contact->phone)) {
        $whatsapp = \App\Support\WhatsApp::url("Assalam o Alaikum {$contact->name}! Thank you for contacting Khan Super Store. ", $number);
    }
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-kss-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> All messages</a>

    <div class="d-flex flex-wrap gap-2">
        <form method="POST" action="{{ route('admin.contacts.toggle', $contact->id) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="value" value="0">
            <button type="submit" class="btn btn-kss-outline btn-sm"><i class="fa-regular fa-envelope"></i> Mark as unread</button>
        </form>
        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal"
                data-delete-url="{{ route('admin.contacts.destroy', $contact->id) }}"
                data-delete-name="this message"
                data-delete-text="The message is removed for good.">
            <i class="fa-regular fa-trash-can"></i> Delete
        </button>
    </div>
</div>

<div class="row g-3 g-lg-4">
    <div class="col-xl-8">
        <div class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h3 class="admin-card-title">{{ $contact->subject ?: 'No subject' }}</h3>
                    <span class="admin-card-sub">Received {{ $contact->created_at->format('d M Y, h:i A') }} ({{ $contact->created_at->diffForHumans() }})</span>
                </div>
            </div>

            <div class="admin-message">{!! nl2br(e($contact->message)) !!}</div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ $mailto }}" class="btn btn-kss"><i class="fa-solid fa-reply"></i> Reply by email</a>
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn order-wa"><i class="fa-brands fa-whatsapp"></i> Reply on WhatsApp</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="admin-card">
            <div class="admin-card-head"><h3 class="admin-card-title">Sender</h3></div>

            <ul class="ord-details list-unstyled mb-0">
                <li><i class="fa-solid fa-user"></i><span>{{ $contact->name }}</span></li>
                <li><i class="fa-solid fa-envelope"></i><a href="mailto:{{ $contact->email }}" class="text-break">{{ $contact->email }}</a></li>
                <li>
                    <i class="fa-solid fa-phone"></i>
                    @if ($contact->phone)
                        <a href="tel:{{ preg_replace('/\s+/', '', $contact->phone) }}">{{ $contact->phone }}</a>
                    @else
                        <span class="text-muted">No phone given</span>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</div>

@include('admin.partials.confirm-delete')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush