<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title', config('app.name'))</title>

  <meta name="description" content="@yield('description', 'Medical Institute')">

  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@500;600;700;800&display=swap"
    rel="stylesheet">

  {{-- Bootstrap --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Font Awesome --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

  {{-- Custom CSS --}}
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  {{-- about --}}
  <link rel="stylesheet" href="{{ asset('css/about.css') }}">
  {{-- programs --}}
  <link rel="stylesheet" href="{{ asset('css/programs.css') }}">
  {{-- news --}}
  <link rel="stylesheet" href="{{ asset('css/news.css') }}">
  {{-- contact --}}
  <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
  {{-- admissions --}}
  <link rel="stylesheet" href="{{ asset('css/admissions.css') }}">

  {{-- application --}}
  <link rel="stylesheet" href="{{ asset('css/application.css') }}">


  {{-- aos --}}
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

  @stack('styles')

</head>

<body>

  {{-- Header --}}
  @include('partials.navbar')

  {{-- Main Content --}}
  <main>
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('partials.footer')

  {{-- Bootstrap --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Custom JS --}}
  <script src="{{ asset('js/main.js') }}"></script>

  @stack('scripts')


  {{-- aos: animation on scroll --}}
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

  <script>

    AOS.init({

      duration: 800,

      once: true,

      offset: 120,

    });

  </script>
</body>

</html>