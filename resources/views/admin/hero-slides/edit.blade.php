@extends('layouts.admin')

@section('title', 'Edit Slide Hero Banner')
@section('page_title', 'Edit Slide Hero Banner')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-[#E2E8F0] p-6">
        <form action="{{ route('admin.hero-slides.update', $heroSlide) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.hero-slides._form', ['heroSlide' => $heroSlide])

            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                        class="min-h-[44px] px-6 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition">
                    Perbarui Slide
                </button>
                <a href="{{ route('admin.hero-slides.index') }}"
                   class="min-h-[44px] inline-flex items-center px-4 rounded-xl border border-[#CBD5E1] text-sm font-medium text-[#475569] hover:bg-[#F8FAFC] transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
