@extends('layouts.app')

@section('title', '社員一覧')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h2 class="md-4 text-xl font-bold">社員一覧</h2>

    <div class="flex items-center gap-2">
        {{-- request()->query() を渡すことで、検索中の条件のままCSV出力できる --}}
        <a href="{{ route('employees.export', request()->query()) }}"
            class="rounded border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
            CSV出力
        </a>

        @can('create', \App\Models\Employee::class)
        <a href="{{ route('employees.create') }}"
            class="rounded bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">
            社員を登録
        </a>
        @endcan
    </div>

</div>

<form method="GET" action="{{ route('employees.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
    <div>
        <label class="mb-1 block text-xs text-gray-600">名前</label>
        <input type="text" name="name" value="{{ request('name') }}" class="rounded border border-gray-300 px-3 py-2 text-sm">
    </div>

    <div>
        <label class="mb-1 block text-xs text-gray-600">部署</label>
        <input type="text"
            name="department_name"
            list="department-list"
            value="{{ request('department_name') }}"
            placeholder="例: 営業"
            class="rounded border border-gray-300 px-4 py-2 text-sm">

        <datalist id="department-list">
            @foreach ($departments as $department)
            <option value="{{ $department->name }}">
                @endforeach
        </datalist>
    </div>

    <div>
        <label class="mb-1 block text-xs text-gray-600">役職</label>
        <select name="position_id" class="rounded border border-gray-300 px-6 py-2 text-sm">
            <option value="">すべて</option>
            @foreach ($positions as $position)
            <option value="{{ $position->id }}"
                @selected(request('position_id')==$position->id)> {{ $position->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="mb-1 block text-xs text-gray-600">ステータス</label>
        <select name="status" class="rounded border border-gray-300 px-4 py-2 text-sm">
            <option value="">すべて</option>
            @foreach ($statuses as $status)
            <option value="{{ $status->value }}" @selected(request('status')==$status->value)>
                {{ $status->label() }}
            </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="rounded bg-gray-800 px-6 py-2 text-sm text-white hover:bg-gray-700">
        検索
    </button>

    <a href="{{ route('employees.index') }}" class="px-2 py-2 text-sm text-gray-600 hover:underline">クリア</a>

</form>

<p class="mb-2 text-sm text-gray-600">{{ $employees->total() }}人</p>

<div class="overflow-x-auto rounded border border-gray-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100 text-left text-gray-600">
            <tr>
                <th class="px-4 py-3">社員コード</th>
                <th class="px-4 py-3">名前</th>
                <th class="px-4 py-3">部署</th>
                <th class="px-4 py-3">役職</th>
                <th class="px-4 py-3">ステータス</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($employees as $employee)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $employee->employee_code }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('employees.show', $employee) }}"
                        class="text-blue-600 hover:underline">
                        {{ $employee->name }}
                    </a>
                </td>
                <td class="px-4 py-3">
                    {{ $employee->currentDepartmentHistories->pluck('department.name')->join(' / ') }}
                </td>
                <td class="px-4 py-3">
                    {{ $employee->currentEmployeePositions->pluck('position.name')->join(' / ') }}
                </td>
                <td class="px-4 py-3">
                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $employee->status->badgeColor() }}">
                        {{ $employee->status->label() }}
                    </span>
                    @if ($employee->retired_at)
                    <span class="ml-1 text-xs text-gray-500">
                        ({{ $employee->retired_at->format('Y/m/d') }})
                    </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                    該当する社員がいません。
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $employees->links() }}
</div>
@endsection