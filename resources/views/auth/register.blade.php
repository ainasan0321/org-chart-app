@extends('layouts.app')

@section('title', 'アカウントを作成')

@section('content')
<div class="flex min-h-[calc(100vh-8rem)] items-center justify-center">
    <div class="w-full max-w-2xl">
        <h2 class="mb-6 text-2xl font-bold">アカウントを作成</h2>

        @php
        $input = 'w-full rounded border border-gray-300 px-3 py-2 text-base';
        $label = 'mb-1 block text-sm text-gray-600';
        $error = 'mt-1 text-sm text-red-600';
        @endphp

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="space-y-5 rounded border border-gray-200 bg-white p-8">

                <div>
                    <label class="{{ $label }}">社員</label>
                    <select name="employee_id" class="{{ $input }}">
                        <option value="">アカウント未作成の社員から選択</option>
                        @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(old('employee_id')===$employee->id)>
                            {{ $employee->employee_code }}　{{ $employee->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('employee_id') <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">メールアドレス(ログイン用)</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="{{ $input }}">
                    @error('email') <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">パスワード(8文字以上)</label>
                    <input type="password" name="password" class="{{ $input }}">
                    @error('password') <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">パスワード(確認)</label>
                    <input type="password" name="password_confirmation" class="{{ $input }}">
                </div>

                <button type="submit"
                    class="rounded bg-gray-800 px-5 py-2 text-base text-white hover:bg-gray-700">
                    作成する
                </button>
            </div>
        </form>
    </div>
</div>
@endsection