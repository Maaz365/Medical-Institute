<nav class="admin-navbar">

  <div class="navbar-left">
    <button id="menu-toggle">
      <i class="fas fa-bars"></i>
    </button>
  </div>

  <div class="navbar-center">
    <form action="{{ route('admin.globalSearch') }}" method="GET" class="search-box">
      <i class="fas fa-search"></i>
      <input type="text" name="search" value="{{ request('globalSearch') }}" placeholder="Search Anything..." required>
      <button type="submit" style="display:none;"></button>
    </form>
  </div>

  <div class="navbar-right">

    @if(auth()->user()->role === 'admin')
      <a href="{{ route('admin.applications.index') }}" class="icon-btn notification-btn">
        <i class="fas fa-bell"></i>

        @if($pendingApplications > 0)
          <span class="badge">
            {{ $pendingApplications }}
          </span>
        @endif
      </a>
    @endif

    <button class="icon-btn" id="dark-toggle">
      <i class="fas fa-moon"></i>
    </button>

    <div class="admin-profile dropdown">

      <a href="#" class="profile-btn dropdown-toggle" data-bs-toggle="dropdown">

        <div class="avatar">
          <img
            src="{{ auth()->user()->application && auth()->user()->application->photo
  ? asset('storage/' . auth()->user()->application->photo)
  : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=ffffff&color=0D6EFD&size=300' }}"
            class="rounded-pill" style="height: 50px; width: 50px; object-fit: cover;">
        </div>

        <div class="profile-info">

          <strong>

            {{ Auth::user()->name }}

          </strong>

          <small>

            @if (Auth::user()->role == 'admin')
              Administrator
            @else
              Student
            @endif

          </small>

        </div>

      </a>

      <ul class="dropdown-menu dropdown-menu-end">

        <li>
          <a class="dropdown-item" href="{{ auth()->user()->role === 'admin'
  ? route('profile.edit')
  : route('student.my-profile') }}">

            <i class="fas fa-user me-2"></i>

            {{ auth()->user()->role === 'admin' ? 'Profile' : 'My Profile' }}

          </a>
        </li>

        <li>
          <hr class="dropdown-divider">
        </li>

        <li>

          <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="dropdown-item text-danger">

              <i class="fas fa-right-from-bracket me-2"></i>

              Logout

            </button>

          </form>

        </li>

      </ul>

    </div>

  </div>

</nav>