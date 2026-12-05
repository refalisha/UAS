            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Menu</div>
                            <a class="nav-link {{request()-> routeIs('admin.dashboard') ? 'active' : ''}}" href="{{route('admin.dashboard')}}">                                
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <a class="nav-link {{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}" href="{{ route('admin.kunjungan.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-car"></i></div>
                                Data Kunjungan
                            </a>
                             <a class="nav-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}" href="{{ route('admin.reservasi.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                                Data Reservasi
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        {{ Auth::user()->name }}
                    </div>
                </nav>
            </div>