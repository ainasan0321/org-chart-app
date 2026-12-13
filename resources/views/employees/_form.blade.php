@php
    $input = 'w-full rounded border border-gray-300 px-3 py-2 text-base disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-500';
    $label = 'mb-1 block text-sm text-gray-600';
    $error = 'mt-1 text-sm text-red-600';
    $isHr = auth()->user()->isHr();
@endphp

<div class="space-y-5 rounded border border-gray-200 bg-white p-8">

    <div>
        <label class="{{ $label }}">社員コード</label>
        <input type="text" name="employee_code"
            value="{{ old('employee_code', $employee->employee_code) }}"
            class="{{ $input }}" @disabled(! $isHr)>
        @error('employee_code') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="{{ $label }}">名前</label>
        <input type="text" name="name"
            value="{{ old('name', $employee->name) }}" class="{{ $input }}">
        @error('name') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="{{ $label }}">メールアドレス</label>
        <input type="email" name="email"
            value="{{ old('email', $employee->email) }}" class="{{ $input }}">
        @error('email') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="{{ $label }}">在籍状況</label>
        <select name="status" class="{{ $input }}" @disabled(! $isHr)>
            @foreach (\App\Enums\EmployeeStatus::cases() as $status)
            <option value="{{ $status->value }}"
                @selected(old('status', ($employee->status ?? \App\Enums\EmployeeStatus::Active)->value) === $status->value)>
                {{ $status->label() }}
            </option>
            @endforeach
        </select>
        @error('status') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="{{ $label }}">入社日</label>
            <input type="date" name="joined_at"
                value="{{ old('joined_at', $employee->joined_at?->format('Y-m-d')) }}"
                class="{{ $input }}" @disabled(! $isHr)>
            @error('joined_at') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="{{ $label }}">退職日</label>
            <input type="date" name="retired_at"
                value="{{ old('retired_at', $employee->retired_at?->format('Y-m-d')) }}"
                class="{{ $input }}" @disabled(! $isHr)>
            @error('retired_at') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit"
            class="rounded bg-gray-800 px-5 py-2 text-base text-white hover:bg-gray-700">
            {{ $submitLabel }}
        </button>
        <a href="{{ url()->previous() }}" class="text-base text-gray-600 hover:underline">キャンセル</a>
    </div>
</div>