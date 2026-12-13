@php
// 現在この部署にいる社員を、役職の高い順に並べる
$members = $department->currentHistories
->map(fn ($h) => $h->employee)
->sortBy(fn ($e) => $e->currentEmployeePositions
->min(fn ($ep) => $ep->position->sort_order) ?? 999)
->values();

$children = $byParent->get($department->id, collect());
@endphp

<li class="mt-4">
    <div class="overflow-hidden rounded border border-gray-200 bg-white">
        <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-3">
            <div>
                <span class="font-bold text-gray-800">{{ $department->name }}</span>
                <span class="ml-2 text-sm text-gray-500">{{ $department->currentHistories->count() }}人</span>
            </div>

            <a href="{{ route('departments.export', $department) }}"
                class="rounded border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">
                CSV出力
            </a>
        </div>

        @if ($members->isNotEmpty())
        <ul class="divide-y divide-gray-100">
            @foreach ($members as $employee)
            <li class="flex items-center gap-4 px-5 py-3 text-base">
                <span class="w-28 shrink-0 text-sm text-gray-500">
                    {{ $employee->currentEmployeePositions->pluck('position.name')->join(' / ') }}
                </span>
                <a href="{{ route('employees.show', $employee) }}"
                    class="text-blue-600 hover:underline">
                    {{ $employee->name }}
                </a>
            </li>
            @endforeach
        </ul>
        @endif
    </div>

    @if ($children->isNotEmpty())
    <ul class="ml-6 border-l-2 border-gray-300 pl-6">
        @foreach ($children as $child)
        @include('organization._node', [
        'department' => $child,
        'byParent' => $byParent,
        ])
        @endforeach
    </ul>
    @endif
</li>