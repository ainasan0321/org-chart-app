@extends('layouts.app')

@section('title', '部署一覧')

@section('content')
<div class="mx-auto max-w-3xl">
    <h2 class="mb-6 text-2xl font-bold">部署一覧</h2>

    <div class="space-y-6">
        @foreach ($roots as $department)
        <div class="overflow-hidden rounded border border-gray-200 bg-white">
            <ul class="divide-y divide-gray-100">
                @include('departments._row', [
                    'department' => $department,
                    'byParent' => $byParent,
                    'depth' => 0,
                ])
            </ul>
        </div>
        @endforeach
    </div>
</div>
@endsection