@extends('layouts.app')

@section('title', '組織図')

@section('content')
<div class="mx-auto max-w-3xl">
    <h2 class="mb-6 text-2xl font-bold">組織図</h2>

    <ul class="space-y-12">
        @foreach ($roots as $department)
            @include('organization._node', [
                'department' => $department,
                'byParent' => $byParent,
            ])
        @endforeach
    </ul>
</div>
@endsection