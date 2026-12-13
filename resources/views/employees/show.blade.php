@extends('layouts.app')

@section('title', $employee->name)

@section('content')
@php
$canManage = auth()->user()->can('manageHistory', $employee);
@endphp

<a href="{{ route('employees.index') }}"
    class="mb-6 inline-block text-base text-blue-600 hover:underline">
    ← 社員一覧に戻る
</a>

{{-- 編集・削除(権限のある人だけ) --}}
@canany(['update', 'delete'], $employee)
<div class="mb-6 flex items-center gap-3">
    @can('update', $employee)
    <a href="{{ route('employees.edit', $employee) }}"
        class="rounded bg-gray-800 px-4 py-2 text-base text-white hover:bg-gray-700">編集</a>
    @endcan

    @can('delete', $employee)
    <form method="POST" action="{{ route('employees.destroy', $employee) }}"
        onsubmit="return confirm('{{ $employee->name }}さんを削除します。履歴も一緒に消えます。よろしいですか?')">
        @csrf
        @method('DELETE')
        <button type="submit"
            class="rounded border border-red-300 px-4 py-2 text-base text-red-600 hover:bg-red-50">
            削除
        </button>
    </form>
    @endcan
</div>
@endcanany

<h2 class="mb-6 text-2xl font-bold">{{ $employee->name }}</h2>

<div class="grid gap-8 xl:grid-cols-2">

    {{-- 左: 基本情報 --}}
    <div class="self-start">
        <h3 class="mb-3 text-lg font-bold">基本情報</h3>
        <div class="overflow-hidden rounded border border-gray-200 bg-white">
            <table class="min-w-full text-base">
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <th class="w-40 bg-gray-100 px-5 py-4 text-left font-medium text-gray-600">社員コード</th>
                        <td class="px-5 py-4">{{ $employee->employee_code }}</td>
                    </tr>
                    <tr>
                        <th class="w-40 bg-gray-100 px-5 py-4 text-left font-medium text-gray-600">現在の部署</th>
                        <td class="px-5 py-4">
                            {{ $employee->departmentHistories->whereNull('end_date')->pluck('department.name')->join(' / ') ?: '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th class="w-40 bg-gray-100 px-5 py-4 text-left font-medium text-gray-600">現在の役職</th>
                        <td class="px-5 py-4">
                            {{ $employee->employeePositions->whereNull('end_date')->pluck('position.name')->join(' / ') ?: '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th class="w-40 bg-gray-100 px-5 py-4 text-left font-medium text-gray-600">メール</th>
                        <td class="px-5 py-4">{{ $employee->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="w-40 bg-gray-100 px-5 py-4 text-left font-medium text-gray-600">在籍状況</th>
                        <td class="px-5 py-4">{{ $employee->status->label() }}</td>
                    </tr>
                    <tr>
                        <th class="w-40 bg-gray-100 px-5 py-4 text-left font-medium text-gray-600">入社日</th>
                        <td class="px-5 py-4">{{ $employee->joined_at?->format('Y/m/d') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="w-40 bg-gray-100 px-5 py-4 text-left font-medium text-gray-600">退職日</th>
                        <td class="px-5 py-4">{{ $employee->retired_at?->format('Y/m/d') ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- 右: 履歴 --}}
    <div class="space-y-8">

        @foreach ($errors->getBag('endHistory')->all() as $message)
        <p class="rounded bg-red-50 px-4 py-2 text-sm text-red-600">{{ $message }}</p>
        @endforeach

        {{-- 所属の履歴 --}}
        <div>
            <h3 class="mb-3 text-lg font-bold">所属の履歴</h3>
            <div class="overflow-x-auto rounded border border-gray-200 bg-white">
                <table class="min-w-full text-base">
                    <thead class="bg-gray-100 text-left text-gray-600">
                        <tr>
                            <th class="px-5 py-4">期間</th>
                            <th class="px-5 py-4">部署</th>
                            <th class="px-5 py-4">理由</th>
                            @if ($canManage)
                            <th class="px-5 py-4">操作</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($employee->departmentHistories as $history)
                        <tr>
                            <td class="px-5 py-4">
                                {{ $history->start_date?->format('Y/m/d') ?? '-' }}
                                〜 {{ $history->end_date?->format('Y/m/d') ?? '現在' }}
                            </td>
                            <td class="px-5 py-4">{{ $history->department->name }}</td>
                            <td class="px-5 py-4">{{ $history->change_reason ?? '-' }}</td>
                            @if ($canManage)
                            <td class="px-5 py-4">
                                @if (is_null($history->end_date))
                                <form method="POST"
                                    action="{{ route('department-histories.end', $history) }}"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="date" name="end_date"
                                        value="{{ now()->format('Y-m-d') }}"
                                        class="rounded border border-gray-300 px-2 py-1 text-sm">
                                    <button type="submit"
                                        class="rounded border border-gray-300 px-3 py-1 text-sm hover:bg-gray-100">
                                        終了
                                    </button>
                                </form>
                                @endif
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $canManage ? 4 : 3 }}"
                                class="px-5 py-8 text-center text-gray-500">履歴がありません。</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 所属の追加(人事部のみ) --}}
            @if ($canManage)
            <form method="POST"
                action="{{ route('employees.department-histories.store', $employee) }}"
                class="mt-3 rounded border border-gray-200 bg-white p-5">
                @csrf
                <p class="mb-3 text-base font-bold">所属を追加(兼務・異動先)</p>

                <div class="grid gap-3 sm:grid-cols-3">
                    <select name="department_id"
                        class="rounded border border-gray-300 px-3 py-2 text-base">
                        <option value="">部署を選択</option>
                        @foreach ($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="start_date" value="{{ now()->format('Y-m-d') }}"
                        class="rounded border border-gray-300 px-3 py-2 text-base">
                    <input type="text" name="change_reason" placeholder="理由(任意)"
                        class="rounded border border-gray-300 px-3 py-2 text-base">
                </div>

                @foreach ($errors->getBag('departmentHistory')->all() as $message)
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @endforeach

                <button type="submit"
                    class="mt-3 rounded bg-gray-800 px-4 py-2 text-base text-white hover:bg-gray-700">
                    追加
                </button>
            </form>
            @endif
        </div>

        {{-- 役職の履歴 --}}
        <div>
            <h3 class="mb-3 text-lg font-bold">役職の履歴</h3>
            <div class="overflow-x-auto rounded border border-gray-200 bg-white">
                <table class="min-w-full text-base">
                    <thead class="bg-gray-100 text-left text-gray-600">
                        <tr>
                            <th class="px-5 py-4">期間</th>
                            <th class="px-5 py-4">役職</th>
                            @if ($canManage)
                            <th class="px-5 py-4">操作</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($employee->employeePositions as $ep)
                        <tr>
                            <td class="px-5 py-4">
                                {{ $ep->start_date?->format('Y/m/d') ?? '-' }}
                                〜 {{ $ep->end_date?->format('Y/m/d') ?? '現在' }}
                            </td>
                            <td class="px-5 py-4">{{ $ep->position->name }}</td>
                            @if ($canManage)
                            <td class="px-5 py-4">
                                @if (is_null($ep->end_date))
                                <form method="POST"
                                    action="{{ route('employee-positions.end', $ep) }}"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="date" name="end_date"
                                        value="{{ now()->format('Y-m-d') }}"
                                        class="rounded border border-gray-300 px-2 py-1 text-sm">
                                    <button type="submit"
                                        class="rounded border border-gray-300 px-3 py-1 text-sm hover:bg-gray-100">
                                        終了
                                    </button>
                                </form>
                                @endif
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $canManage ? 3 : 2 }}"
                                class="px-5 py-8 text-center text-gray-500">履歴がありません。</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 役職の追加(人事部のみ) --}}
            @if ($canManage)
            <form method="POST"
                action="{{ route('employees.employee-positions.store', $employee) }}"
                class="mt-3 rounded border border-gray-200 bg-white p-5">
                @csrf
                <p class="mb-3 text-base font-bold">役職を追加(昇進先・兼務)</p>

                <div class="grid gap-3 sm:grid-cols-2">
                    <select name="position_id"
                        class="rounded border border-gray-300 px-3 py-2 text-base">
                        <option value="">役職を選択</option>
                        @foreach ($positions as $position)
                        <option value="{{ $position->id }}">{{ $position->name }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="start_date" value="{{ now()->format('Y-m-d') }}"
                        class="rounded border border-gray-300 px-3 py-2 text-base">
                </div>

                @foreach ($errors->getBag('employeePosition')->all() as $message)
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @endforeach

                <button type="submit"
                    class="mt-3 rounded bg-gray-800 px-4 py-2 text-base text-white hover:bg-gray-700">
                    追加
                </button>
            </form>
            @endif
        </div>

    </div>
</div>
@endsection