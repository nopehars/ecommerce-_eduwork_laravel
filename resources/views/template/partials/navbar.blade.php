<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid px-4">
    {{-- Brand --}}
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">
      SHOP.CO
    </a>

    {{-- Toggler button (hamburger menu on mobile) --}}
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    {{-- Collapsible content --}}
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      {{-- Left: Navigation links --}}
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link {{ request()->get('category') === 'Men' ? 'active' : '' }}" href="?category=Men">Men</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->get('category') === 'Women' ? 'active' : '' }}" href="?category=Women">Women</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->get('category') === 'Kids' ? 'active' : '' }}" href="?category=Kids">Kids</a>
        </li>
      </ul>

      {{-- Right: Search Form + Cart --}}
      <div class="d-flex align-items-center gap-2">
        <form action="{{ route('products') }}" method="GET" class="d-flex" role="search">
          <input 
            class="form-control me-2" 
            type="search" 
            name="search"
            placeholder="Search products..." 
            aria-label="Search" 
            value="{{ request('search') }}" {{-- supaya nilai tetap muncul setelah submit --}}
          />
          <button class="btn btn-outline-success" type="submit">Search</button>
        </form>

        
        {{-- Cart Button --}}
        <a href="{{ route('cart') }}" class="btn btn-outline-light position-relative">
          🛒 Cart
          {{-- Badge jumlah item (opsional, sementara bisa diisi 0) --}}
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            0
          </span>
        </a>
        @guest
          <a href="{{ route('login') }}" class="btn btn-primary ml-2" type="submit">Login</a>
        @endguest
      </div>
    </div>
  </div>
</nav>
<!-- NAVBAR END -->
