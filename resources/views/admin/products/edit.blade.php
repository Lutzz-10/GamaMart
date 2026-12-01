@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
    <div class="max-w-3xl bg-white rounded-lg border border-[#252238]/10 p-6">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" data-loading-form>
            @csrf
            @method('PUT')
            @include('admin.products._form')
        </form>
    </div>
@endsection
