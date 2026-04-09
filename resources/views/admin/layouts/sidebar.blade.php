<div class="d-flex">
  <div class="bg-dark text-white p-3 d-flex flex-column justify-content-between" style="width: 240px; min-height: 100vh;">
    
    <div>
      <h5 class="text-center mb-4 border-bottom pb-2">Admin Menu</h5>
      <ul class="nav flex-column">
        <li class="nav-item mb-2">
          <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'fw-bold text-warning' : '' }}">
            🏠 Dashboard
          </a>
        </li>
        <li class="nav-item mb-2">
          <a href="{{ route('admin.products.index') }}" class="nav-link text-white {{ request()->routeIs('admin.products.*') ? 'fw-bold text-warning' : '' }}">
            📦 Products
          </a>
        </li>
		<li class="nav-item mb-2">
  <a href="{{ route('admin.subproducts.create') }}" 
     class="nav-link text-white {{ request()->routeIs('admin.subproducts.*') ? 'fw-bold text-warning' : '' }}">
     ➕ Add Sub Product
  </a>
</li>

        <li class="nav-item mb-2">
          <a href="{{ route('admin.management.index') }}" class="nav-link text-white {{ request()->routeIs('admin.management.*') ? 'fw-bold text-warning' : '' }}">
            👥 Management Team
          </a>
        </li>
		<li class="nav-item mb-2">
		  <a href="{{ route('admin.blog.index') }}" class="nav-link text-white {{ request()->routeIs('admin.blog.*') ? 'fw-bold text-warning' : '' }}">
			📝 Blog
		  </a>
		</li>
		<li class="nav-item mb-2">
		  <a href="{{ route('admin.career.index') }}" class="nav-link text-white {{ request()->routeIs('admin.career.*') ? 'fw-bold text-warning' : '' }}">
			💼 Career Openings
		  </a>
		</li>
			<li class="nav-item mb-2">
		  <a href="{{ route('admin.media.index') }}" class="nav-link text-white {{ request()->routeIs('admin.media.*') ? 'fw-bold text-warning' : '' }}">
			🖼 Media
		  </a>
		</li>
		<li class="nav-item mb-2">
			<a href="{{ route('admin.events.index') }}" class="nav-link text-white {{ request()->routeIs('admin.events.*') ? 'fw-bold text-warning' : '' }}">
				📅 Upcoming Events
			</a>
		</li>
			<li class="nav-item mb-2">
	  <a href="{{ route('admin.gallery.index') }}" 
		 class="nav-link text-white {{ request()->routeIs('admin.gallery.*') ? 'fw-bold text-warning' : '' }}">
		 🖼️ Gallery
	  </a>
	</li>




      </ul>
    </div>

    <!-- 🔹 Logout Section -->
    <div class="mt-auto border-top pt-3 text-center">
      <form method="GET" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">
          🚪 Logout
        </button>
      </form>
      <p class="small mt-2 text-muted">© Reckon Admin</p>
    </div>
  </div>

  <div class="flex-grow-1 p-4 bg-light">
    {{-- Page content will load here --}}
    @yield('content')
  </div>
</div>
