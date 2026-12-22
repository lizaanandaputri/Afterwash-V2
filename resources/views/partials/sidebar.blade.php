<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-droplet-fill"></i>
        <span>Program Laundry</span>
    </div>
    <div class="sidebar-role">{{ $roleLabel }}</div>

    <nav class="sidebar-menu">
        @foreach ($menus as $menu)
            @if (Route::has($menu['route']))
                <a href="{{ route($menu['route']) }}"
                   class="menu-link {{ request()->routeIs($menu['route'] . '*') ? 'active' : '' }}">
                    <i class="bi {{ $menu['icon'] }}"></i>
                    <span>{{ $menu['label'] }}</span>
                </a>
            @else
                <span class="menu-link disabled" title="Belum tersedia">
                    <i class="bi {{ $menu['icon'] }}"></i>
                    <span>{{ $menu['label'] }}</span>
                    <span class="menu-badge">Segera</span>
                </span>
            @endif
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
        </form>
    </div>
</aside>