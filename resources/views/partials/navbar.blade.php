<nav>
    <div class="brand">⛺ Outdoor Gear Rental</div>
    @auth
        <ul>
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('gears.index') }}" class="{{ request()->routeIs('gears.*') ? 'active' : '' }}">Alat Outdoor</a></li>
            @if (auth()->user()->role === 'admin')
                <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a></li>
            @endif
            <li><a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Penyewa</a></li>
            <li><a href="{{ route('rentals.index') }}" class="{{ request()->routeIs('rentals.index') || request()->routeIs('rentals.create') || request()->routeIs('rentals.show') || request()->routeIs('rentals.edit') ? 'active' : '' }}">Penyewaan</a></li>
            <li><a href="{{ route('rentals.report') }}" class="{{ request()->routeIs('rentals.report') ? 'active' : '' }}">Laporan</a></li>
        </ul>
        <div class="navbar-user">
            <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    @endauth
    @guest
        <a href="{{ route('login') }}" style="color:#fff;">Login</a>
    @endguest
</nav>