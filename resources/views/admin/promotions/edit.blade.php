@extends('layouts.admin')

@section('title', 'Edit Promo')
@section('page_title', 'Edit Promo & Diskon')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.promotions.update', $promotion) }}" data-loading-form>
            @csrf
            @method('PUT')
            @include('admin.promotions._form')
        </form>
    </div>
@endsection
