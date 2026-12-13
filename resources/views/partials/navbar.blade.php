<nav class="navbar">
    <div class="navbar-container">

        <a href="{{ url('/') }}" class="navbar-brand">
            <span class="brand-icon"></span>
            <span>Sports Venue</span>
        </a>

        <ul class="navbar-menu">
            <li>
                <a href="#" onclick="return false;">
                    Lapangan & Area
                </a>
            </li>

            <li>
                <a href="#" onclick="return false;">
                    Sewa Alat
                </a>
            </li>

            <li>
                <a href="{{ route('customer.index') }}"
                   class="{{ request()->routeIs('customer.*') ? 'active' : '' }}">
                    Customer & Member
                </a>
            </li>

            <li>
                <a href="#" onclick="return false;">
                    Instruktur & Pelatih
                </a>
            </li>
        </ul>

        <div class="navbar-user">
            @auth
                <span class="user-name">
                    👤 {{ auth()->user()->name }}
                    ({{ ucfirst(auth()->user()->role) }})
                </span>
            @endauth

            <form action="{{ route('logout') }}" method="POST"
                onsubmit="return confirm('Yakin ingin logout?');">

             @csrf

                <button type="submit" class="btn-logout">
                    Logout
                </button>

            </form>
        </div>

    </div>
</nav>