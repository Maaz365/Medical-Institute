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
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-house"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.applications.index') }}"
        class="{{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
        <i class="fas fa-file-signature"></i>
        <span>Applications</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.programs.index') }}">
        <i class="fas fa-book-medical"></i>
        <span>Programs</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.requirements.index') }}"
        class="{{ request()->routeIs('admin.requirements.*') ? 'active' : '' }}">
        <i class="fas fa-list-check"></i>
        <span>Requirements</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
        <i class="fas fa-newspaper"></i>
        <span>News</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.students.index') }}"
        class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">

        <i class="fas fa-user-graduate"></i>
        <span>Students</span>

      </a>
    </li>

    <li class="has-submenu {{ request()->routeIs('admin.settings.*') ? 'open' : '' }}">

      <a href="#" class="submenu-toggle text-dark">

        <div>
          <i class="fas fa-cog"></i>
          <span>Settings</span>
        </div>

        <i class="fas fa-chevron-down arrow"></i>

      </a>

      <ul class="submenu">

        <li>
          <a href="{{ route('admin.settings.homepage') }}"
            class="{{ request()->routeIs('admin.settings.homepage*') ? 'active' : '' }}">
            Home page
          </a>
        </li>

        <li>
          <a href="{{ route('admin.settings.about.edit') }}"
            class="{{ request()->routeIs('admin.settings.about.*') ? 'active' : '' }}">
            About Page
          </a>
        </li>

        <li class="submenu-item">
          <a href="{{ route('admin.settings.contact.edit') }}"
            class="{{ request()->routeIs('admin.settings.contact.*') ? 'active' : '' }}">
            Contact Page
          </a>
        </li>

      </ul>

    </li>

  </ul>

  <div class="sidebar-footer">
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button class="logout-btn">
        <i class="fas fa-right-from-bracket"></i>
        <span>Logout</span>
      </button>
    </form>
  </div>

</aside>