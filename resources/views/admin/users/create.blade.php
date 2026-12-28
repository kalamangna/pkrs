@extends('layouts.admin')

@section('title', 'Tambah Akun — Panel Admin')
@section('heading', 'Tambah Akun Petugas')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.users.store') }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              @pageshow.window="submitting = false">
            @csrf
            @include('admin.users._form')
        </form>
    </div>
@endsection
