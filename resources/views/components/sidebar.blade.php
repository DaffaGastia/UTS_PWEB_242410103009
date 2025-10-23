<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="/dashboard">
                    🏠 Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('pengelolaan') ? 'active' : '' }}" href="/pengelolaan">
                    💊 Pengelolaan Obat
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('profile') ? 'active' : '' }}" href="/profile">
                    👤 Profil Admin
                </a>
            </li>
        </ul>
    </div>
</nav>
