@extends('layouts.admin')

@section('title', 'Add Product | Admin')
@section('page_title', 'Add product')

@section('content')
    @include('admin.products._form')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush