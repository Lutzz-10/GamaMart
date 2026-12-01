@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#252238]/10 p-6">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" data-loading-form>
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
@endsection
