<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
  @include('partials.navbar')

  <main class="flex-grow-1 container mt-5 pt-4">
    @yield('content')
  </main>

  @include('partials.footer')

  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  @stack('scripts')
</body>
</html>
