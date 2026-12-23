<aside class="sidebar">
     <nav class="nav flex-column">
         <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <i class="bi bi-house"></i> Tong quan 
</a>
            <a class="nav-link {{ request()->routeIs('giang-vien.*') ? 'active' : '' }}" href="{{ route('giang-vien.index') }}">
                <i class="bi bi-people"></i> quan ly giang vien
            </a>
            <div class="menu-title"><i class="bi bi-gear"></i> Hệ thống</div> 

        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"> 

            <i class="bi bi-info-circle"></i> Giới thiệu 

        </a> 

    </nav> 
</aside>