@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#252238]/10 p-6">
        <form method="POST" action="{{ route('admin.categories.store') }}" data-loading-form>
            @csrf
            @include('admin.categories._form')
        </form>
    </div>
@endsection
