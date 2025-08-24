<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'My App')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body>

    <aside class="sidebar fixed top-0 left-0 bottom-0 w-64 bg-white border-r p-4 overflow-y-auto">
        @include('partials.sidebar')
    </aside>

    <div class="min-h-screen pl-64 flex flex-col">

        @include('partials.header')

        <main class="flex-1 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-blue-500">
                    @yield('page-title')
                </h2>

                <div>
                    @yield('page-action')
                </div>
            </div>
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

</body>

</html>
