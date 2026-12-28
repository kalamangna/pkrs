@extends('layouts.admin')

@section('title', 'Ubah Kategori — Panel Admin')
@section('heading', 'Ubah Kategori Edukasi')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              @pageshow.window="submitting = false">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
@endsection
