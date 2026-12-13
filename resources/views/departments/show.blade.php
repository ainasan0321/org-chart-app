@extends('layouts.app')

@section('title', $department->name)

@section('content')
{{-- たどり道 --}}
<nav class="mb-4 text-base text-gray-500">
    <a href="{{ route('departments.index') }}" class="text-blue-600 hover:underline">部署一覧
    </a>

    @foreach ($ancestors as $ancestor)
    <span class="mx-1"></span>
    <a href="{{ route('departments.show', $ancestor) }}"
        class="text-blue-600 hover:underline">{{ $ancestor->name }}</a>
    @endforeach
    <span class="mx-1"></span>
    <span>{{ $department->name }}</span>
</nav>

<div class="mb-4 flex items-center justify-between">
    <h2 class="mb-6 text-2xl font-bold">{{ $department->name }}</h2>
    <a href="{{ route('departments.export', $department) }}"
        class="rounded border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
        CSV出力
    </a>
</div>

<div class="grid gap-8 xl:grid-cols-2">

    {{-- 所属社員 --}}
    <div>
        <h3 class="mb-3 text-lg font-bold">所属社員({{ $histories->count() }}人)</h3>
        <div class="overflow-x-auto rounded border border-gray-200 bg-white">
            <table class="min-w-full text-base">
                <thead class="bg-gray-100 text-left text-gray-600">
                    <tr>
                        <th class="px-5 py-4">名前</th>
                        <th class="px-5 py-4">役職</th>
                        <th class="px-5 py-4">配属日</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($histories as $history)
                    <tr>
                        <td class="px-5 py-4">
                            <a href="{{ route('employees.show', $history->employee) }}"
                                class="text-blue-600 hover:underline">
                                {{ $history->employee->name }}
                            </a>
                        </td>
                        <td class="px-5 py-4">
                            {{ $history->employee->currentEmployeePositions->pluck('position.name')->join(' / ') ?: '-' }}
                        </td>
                        <td class="px-5 py-4">
                            {{ $history->start_date?->format('Y/m/d') ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-gray-500">
                            この部署に直接所属している社員はいません。
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 下位部署 --}}
    <div class="self-start">
        <h3 class="mb-3 text-lg font-bold">下位部署</h3>
        <div class="overflow-hidden rounded border border-gray-200 bg-white">
            <ul class="divide-y divide-gray-100">
                @forelse ($department->children as $child)
                <li class="flex items-center justify-between px-5 py-4 text-base">
                    <a href="{{ route('departments.show', $child) }}"
                        class="text-blue-600 hover:underline">{{ $child->name }}</a>
                    <span class="text-sm text-gray-500">{{ $child->current_histories_count }}人</span>
                </li>
                @empty
                <li class="px-5 py-8 text-center text-base text-gray-500">
                    下位部署はありません。
                </li>
                @endforelse
            </ul>
        </div>
    </div>

</div>
@endsection