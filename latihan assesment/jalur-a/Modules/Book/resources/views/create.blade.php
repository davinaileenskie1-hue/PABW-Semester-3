@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('book.index') }}">Buku</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-plus-circle me-1"></i>Tambah Buku Baru</h5>
        </div>
        <div class="card-body">
            @include('book::_form')
        </div>
    </div>
@endsection
