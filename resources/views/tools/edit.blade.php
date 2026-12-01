@extends('layouts.app')
@section('title', 'Edit Alat')

@section('content')
<h1 class="text-3xl md:text-5xl uppercase mb-8">EDIT ALAT</h1>
@include('tools._form', ['tool' => $tool, 'route' => route('tools.update', $tool), 'method' => 'PUT', 'submit' => 'PERBARUI ALAT'])
@endsection
