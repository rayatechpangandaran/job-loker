<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin_usaha.dashboard') }}">
                <i class="icon-grid menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false"
                aria-controls="ui-basic">
                <i class="icon-layout menu-icon"></i>
                <span class="menu-title">Data Master</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="{{ route('admin_usaha.lowongan.index') }}">Lowongan
                            Kerja</a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" href="">Artikel</a></li>
                    <li class="nav-item"> <a class="nav-link" href="">Data Pelamar</a>
                    </li>
                </ul>
            </div>
        </li>
    </ul>
</nav>
