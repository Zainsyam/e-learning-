<div id="sidebar">
  <div class="sidebar-wrapper active">
    <div class="sidebar-header position-relative">
      <div class="d-flex justify-content-between align-items-center">
        <div class="logo">
          <a href="{{ route('dashboard.index') }}"><img src="/img/logo/logo.png" alt="Logo"></a>
        </div>
        <div class="sidebar-toggler x">
          <a href="#" class="sidebar-hide d-xl-none d-block">
            <i class="bi bi-x bi-middle"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="sidebar-menu">
      <ul class="menu">
        {{-- Menu yang bisa diakses semua role --}}
        <li class="sidebar-item {{ Request::is('dashboard') ? 'active' : '' }}">
          <a href="{{ route('dashboard.index') }}" class="sidebar-link">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
          </a>
        </li>

        {{-- Menu khusus untuk Admin dan Teacher --}}
        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
        <li class="sidebar-title">Manajemen</li>

        {{-- Menu khusus untuk Admin --}}
        @if(auth()->user()->role == 'admin')
        <li class="sidebar-item {{ Request::is('user*') ? 'active' : '' }}">
          <a href="{{ route('user.index') }}" class="sidebar-link">
            <i class="bi bi-person-fill-gear"></i>
            <span>Data User</span>
          </a>
        </li>
        @endif

        <li class="sidebar-item {{ Request::is('teachers*') ? 'active' : '' }}">
          <a href="{{ route('teachers.index') }}" class="sidebar-link">
            <i class="bi bi-person-video3"></i>
            <span>Manajemen Guru</span>
          </a>
        </li>

        <li class="sidebar-item {{ Request::is('students*') ? 'active' : '' }}">
          <a href="{{ route('students.index') }}" class="sidebar-link">
            <i class="bi bi-people-fill"></i>
            <span>Manajemen Siswa</span>
          </a>
        </li>

        <li class="sidebar-item {{ Request::is('classes') ? 'active' : '' }}">
            <a href="{{ route('classes.index') }}" class="sidebar-link">
                <i class="bi bi-journal-bookmark-fill"></i>
                <span>Manajemen Kelas</span>
            </a>
        </li>

        <li class="sidebar-item {{ Request::is('badges*') ? 'active' : '' }}">
            <a href="{{ route('badges.index') }}" class="sidebar-link">
                <i class="bi bi-award-fill"></i>
                <span>Manajemen Badge</span>
            </a>
        </li>
        @endif
        
        {{-- Menu khusus untuk Student --}}
        @if(auth()->user()->role == 'student' || auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
        <li class="sidebar-title">Menu Pengguna</li>
         <li class="sidebar-item {{ Request::is('classes-with-materials') ? 'active' : '' }}">
            <a href="{{ route('classes.all') }}" class="sidebar-link">
                <i class="bi bi-card-list"></i>
                <span>Daftar Kelas</span>
            </a>
        </li>
        @endif

        {{-- Menu yang bisa diakses semua role --}}
        <li class="sidebar-title">Akun</li>
        <li class="sidebar-item has-sub {{ Request::is('profile*') ? 'active' : '' }}">
            <a href="#" class="sidebar-link">
                <i class="bi bi-person-circle"></i>
                <span>Profil Saya</span>
            </a>
            <ul class="submenu {{ Request::is('profile*') ? 'active' : '' }}">
                <li class="submenu-item {{ Request::is('profile/show') ? 'active' : '' }}">
                    <a href="{{ route('profile.show') }}" class="submenu-link">Lihat Profil</a>
                </li>
                <li class="submenu-item {{ Request::is('profile/editdata') ? 'active' : '' }}">
                    <a href="{{ route('profile.editdata') }}" class="submenu-link">Edit Data</a>
                </li>
                <li class="submenu-item {{ Request::is('profile/editfoto') ? 'active' : '' }}">
                    <a href="{{ route('profile.editfoto') }}" class="submenu-link">Ganti Foto</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item">
            <a href="#" class="sidebar-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>

      </ul>
    </div>
  </div>
</div>
