@extends('layouts.app')

@section('title', $judul)

@section('content')
    <h4>{{ $judul }}</h4>
    <p class="text-muted">{{ $keterangan }}</p>
@endsection