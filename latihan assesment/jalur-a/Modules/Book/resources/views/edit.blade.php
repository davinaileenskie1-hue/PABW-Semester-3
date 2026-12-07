@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('book.index') }}">Buku</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-pencil-square me-1"></i>Edit Buku</h5>
            <span class="badge text-bg-light border">ID #{{ $book->id }}</span>
        </div>
        <div class="card-body">
            @include('book::_form')
        </div>
    </div>
@endsection
