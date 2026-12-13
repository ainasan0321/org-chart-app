@extends('layouts.app')

@section('title', '社員を編集')

@section('content')
<h2 class="mb-6 text-2xl font-bold">社員を編集</h2>

<form method="POST" action="{{ route('employees.update', $employee) }}" class="max-w-2xl">
    @csrf
    @method('PUT')
    @include('employees._form', [
    'employee' => $employee,
    'submitLabel' => '更新する',
    ])
</form>
@endsection