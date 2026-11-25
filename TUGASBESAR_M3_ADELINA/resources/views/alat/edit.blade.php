@extends('layouts.app')
@section('title', 'Edit Alat')

@section('content')
<h4>Edit Alat</h4>
<form action="{{ route('alat.update', $alat) }}" method="POST" class="card card-body">
    @csrf @method('PUT')
    @include('alat._form', ['alat' => $alat])
</form>
@endsection