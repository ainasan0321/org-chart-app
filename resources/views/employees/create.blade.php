@extends('layouts.app')

@section('title', '社員を登録')

@section('content')
<div class="flex min-h-[calc(100vh-3rem)] items-center justify-center">
    <div class="w-full max-w-2xl">
        <h2 class="mb-6 text-2xl font-bold">社員を登録</h2>

        <form method="POST" action="{{ route('employees.store') }}">
            @csrf
            @include('employees._form', [
            'employee' => new \App\Models\Employee,
            'submitLabel' => '登録する',
            ])
        </form>
    </div>
</div>
@endsection