@extends('layouts.admin')

@section('title', 'Tambah Inovasi — Panel Admin')
@section('heading', 'Tambah Inovasi PKRS')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.innovations.store') }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              @pageshow.window="submitting = false">
            @csrf
            @include('admin.innovations._form')
        </form>
    </div>
@endsection
