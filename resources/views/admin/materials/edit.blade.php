@extends('layouts.admin')

@section('title', 'Ubah Materi — Panel Admin')
@section('heading', 'Ubah Materi Edukasi')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.materials.update', $material) }}" method="POST" enctype="multipart/form-data"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              @pageshow.window="submitting = false">
            @csrf
            @method('PUT')
            @include('admin.materials._form')
        </form>
    </div>
@endsection
