@extends('layouts.admin')

@section('title', 'Ubah Akun — Panel Admin')
@section('heading', 'Ubah Akun Petugas')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.users.update', $user) }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              @pageshow.window="submitting = false">
            @csrf
            @method('PUT')
            @include('admin.users._form')
        </form>
    </div>
@endsection
