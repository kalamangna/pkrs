@extends('layouts.admin')

@section('title', 'Ubah Inovasi — Panel Admin')
@section('heading', 'Ubah Inovasi PKRS')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.innovations.update', $innovation) }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              @pageshow.window="submitting = false">
            @csrf
            @method('PUT')
            @include('admin.innovations._form')
        </form>
    </div>
@endsection
