<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', '組織図アプリ')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-200 text-gray-800">

    @php
    // [表示名, ルート名, 選択中の判定]
    $menus = [
    ['社員一覧', 'employees.index', 'employees.*'],
    ['部署', 'departments.index', 'departments.*'],
    ['組織図', 'organization.index', 'organization.*'],
    ];

    if (auth()->user()->can('register-user')) {
    $menus[] = ['アカウント作成', 'register', 'register'];
    }
    @endphp

    <div class="flex min-h-screen flex-col">

        {{-- ヘッダー --}}
        <header class="border-b border-gray-400 bg-gray-300 text-gray-900">
            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3 px-4 py-3
                lg:grid lg:h-20 lg:grid-cols-[1fr_auto_1fr] lg:px-6 lg:py-0">

                {{-- 左: アプリ名とユーザー名 --}}
                <div class="leading-tight">
                    <p class="text-xl font-bold lg:text-2xl">組織図アプリ</p>
                    <p class="text-xs text-gray-700 sm:text-sm">ようこそ{{ auth()->user()->name }}さん</p>
                </div>

                {{-- 中央: メニュー(狭い画面では2段目に回す) --}}
                <nav class="order-last flex w-full gap-1 overflow-x-auto lg:order-none lg:w-auto lg:gap-4 lg:overflow-visible">
                    @foreach ($menus as [$label, $route, $pattern])
                    <a href="{{ route($route) }}"
                        class="flex-1 whitespace-nowrap border-b-2 px-3 py-2 text-center text-sm transition lg:w-40 lg:flex-none lg:text-lg {{ request()->routeIs($pattern)
                            ? 'border-gray-800 font-bold text-gray-900'
                            : 'border-transparent text-gray-600 hover:border-gray-500 hover:text-gray-900' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </nav>

                {{-- 右: ログアウト --}}
                <form method="POST" action="/logout" class="lg:justify-self-end">
                    @csrf
                    <button type="submit"
                        class="rounded border border-gray-400 bg-white px-3 py-2 text-sm text-gray-800 shadow-sm hover:bg-gray-100">
                        ログアウト
                    </button>
                </form>
            </div>
        </header>

        {{-- メイン部分 --}}
        <main class="min-w-0 flex-1 p-6">
            <div class="mx-auto w-full max-w-6xl">
                @if (session('success'))
                <p class="mb-4 rounded bg-green-100 px-4 py-2 text-sm text-green-800">
                    {{ session('success') }}
                </p>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>