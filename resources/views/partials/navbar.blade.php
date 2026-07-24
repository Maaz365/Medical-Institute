<header>

  <nav class="navbar navbar-expand-lg custom-navbar fixed-top">

    <div class="container">

      {{-- Logo --}}
      <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">

        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">

        <div class="ms-2">

          <h5 class="mb-0">Kabul Online <br> <span>Medical Institute</span></h5>

        </div>

      </a>

      {{-- Mobile Toggle --}}
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarMenu">

        <i class="fas fa-bars"></i>

      </button>

      {{-- Menu --}}
      <div class="collapse navbar-collapse" id="navbarMenu">

        <ul class="navbar-nav mx-auto">

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
              Home
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
              About
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('programs') ? 'active' : '' }}" href="{{ route('programs') }}">
              Programs
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admissions') ? 'active' : '' }}" href="{{ route('admissions') }}">
              Admissions
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('news') ? 'active' : '' }}" href="{{ route('news') }}">
              News
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
              Contact
            </a>
          </li>

        </ul>

        @guest
          <a href="{{ route('applications.create') }}" class="btn btn-primary rounded-pill me-2">
            Apply Now
          </a>
          <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill">
            Login
          </a>
        @endguest

        @auth
              <a class="rounded-pill me-2" href="{{ auth()->user()->role == 'admin'
          ? route('admin.dashboard')
          : route('student.dashboard') }}" class="btn btn-primary">
                Dashboard
              </a>

              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger">
                  Logout
                </button>
              </form>
        @endauth

      </div>

    </div>

  </nav>

</header>