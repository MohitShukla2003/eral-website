<!DOCTYPE html>
<html lang="en">

<head>

    @include('partials.head')

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('style')

</head>

<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.quote-modal')
    @include('partials.scripts')

    {{-- Common JS --}}
    <script src="{{ asset('js/app.js') }}"></script>

    {{-- Page Specific JS --}}
    @stack('scripts')

</body>
</html>