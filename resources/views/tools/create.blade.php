@extends('layouts.app')
@section('title', 'Tambah Alat')

@section('content')
<h1 class="text-3xl md:text-5xl uppercase mb-8">TAMBAH ALAT</h1>
@include('tools._form', ['tool' => $tool, 'route' => route('tools.store'), 'method' => 'POST', 'submit' => 'SIMPAN ALAT'])
@endsection
