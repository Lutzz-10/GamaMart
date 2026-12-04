@extends('layouts.admin')

@section('title', 'Tulis Artikel')
@section('page_title', 'Tulis Artikel Baru')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-[#E2E8F0] p-6">
        <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" data-loading-form>
            @csrf
            @include('admin.posts._form')
        </form>
    </div>
@endsection
