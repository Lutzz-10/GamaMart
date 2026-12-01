@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk')

@section('content')
    <div class="max-w-3xl bg-white rounded-lg border border-[#252238]/10 p-6">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" data-loading-form>
            @csrf
            @include('admin.products._form')
        </form>
    </div>
@endsection
