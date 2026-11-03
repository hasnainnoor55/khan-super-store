@extends('layouts.admin')

@section('title', 'Add Category | Admin')
@section('page_title', 'Add category')

@section('content')
    @include('admin.categories._form')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush