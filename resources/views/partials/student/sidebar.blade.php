<aside id="sidebar">
  <div class="sidebar-header">
    <a href="{{ route('home') }}" class="logo d-flex text-center text-align-center" height="60px">
      <img src="{{ asset('images/logo.png') }}" alt="logo"
        style="height: 50px; width: 50px; margin-top: 4px; margin-right: 5px;">
      <div class="d-flex flex-column justify-content-center">
        <span style="color: #0095e4; margin-bottom: -4px; text-align: left;">Online Kabul</span>
        <span style="color: #00599b; margin-top: -4px;"> Medical Institute</span>
      </div>
    </a>
  </div>

  <ul class="sidebar-menu">
    <li>
      <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
        <i class="fas fa-house"></i>
        <span>Dashboard</span>
      </a>
    </li>
    <li>
      <a href="{{ route('student.my-profile') }}" class="{{ request()->routeIs('student.my-profile*') ? 'active' : '' }}">
        <i class="fas fa-user"></i>
        <span>My Profile</span>
      </a>
    </li>
    <li>
      <a href="{{ route('student.my-program') }}"
        class="{{ request()->routeIs('student.my-program') ? 'active' : '' }}">
        <i class="fas fa-graduation-cap"></i>
        <span>My Program</span>
      </a>
    </li>
    <li>
      <a href="{{ route('student.announcements') }}"
        class="{{ request()->routeIs('student.announcements*') ? 'active' : '' }}">
        <i class="fas fa-bullhorn"></i>
        <span>Announcements</span>
      </a>
    </li>

    <li>
      <a href="{{ route('student.change-password') }}"
        class="{{ request()->routeIs('student.change-password*') ? 'active' : '' }}">
        <i class="fas fa-lock"></i>
        <span>Reset Password</span>
      </a>
    </li>
  </ul>

  <div class="sidebar-footer" style="padding-bottom: 65px">
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button class="logout-btn">
        <i class="fas fa-right-from-bracket"></i>
        <span>Logout</span>
      </button>
    </form>
  </div>

</aside>