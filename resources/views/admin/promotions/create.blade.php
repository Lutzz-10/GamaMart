@extends('layouts.admin')

@section('title', 'Tambah Promo')
@section('page_title', 'Tambah Promo & Diskon')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.promotions.store') }}" data-loading-form>
            @csrf
            @include('admin.promotions._form')
        </form>
    </div>
@endsection
