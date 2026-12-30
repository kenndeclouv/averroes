<li class="menu-item {{ request()->routeIs('parent.home') ? 'active' : '' }}">
    <a href="{{ route('parent.home') }}" class="menu-link">
        <i class="menu-icon fa-solid fa-home fs-6"></i>
        <div class="text-truncate">
            Dashboard
        </div>
    </a>
</li>
<li class="menu-item {{ request()->routeIs('parent.spp.*') ? 'active' : '' }}">
    <a href="{{ route('parent.spp.index') }}" class="menu-link">
        <i class="menu-icon fa-solid fa-file-invoice-dollar fs-6"></i>
        <div class="text-truncate">
            Kartu SPP
        </div>
    </a>
</li>
