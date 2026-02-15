 <div class="sidebar" data-background-color="dark">
     <div class="sidebar-logo">
         <!-- Logo Header -->
         <div class="logo-header" data-background-color="dark">
             <a href="#" class="logo">
                 <div class="text-white">Si Akad</div>

             </a>
             <div class="nav-toggle">
                 <button class="btn btn-toggle toggle-sidebar">
                     <i class="gg-menu-right"></i>
                 </button>
                 <button class="btn btn-toggle sidenav-toggler">
                     <i class="gg-menu-left"></i>
                 </button>
             </div>
             <button class="topbar-toggler more">
                 <i class="gg-more-vertical-alt"></i>
             </button>
         </div>
         <!-- End Logo Header -->
     </div>
     <div class="sidebar-wrapper scrollbar scrollbar-inner">
         <div class="sidebar-content">
             <ul class="nav nav-secondary">

                 {{-- Golongan --}}


                 @if (auth()->user()->role == 'admin')
                     {{-- dashboard --}}
                     <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                         <a href="{{ route('dashboard') }}">
                             <i class="fas fa-home"></i>
                             <p>Dashboard</p>
                         </a>
                     </li>

                     <li class="nav-item {{ request()->routeIs('getgolongan') ? 'active' : '' }}">
                         <a href="{{ route('getgolongan') }}">
                             <i class="fas fa-layer-group"></i>
                             <p>Golongan</p>
                         </a>
                     </li>

                     {{-- Ruangan --}}
                     <li class="nav-item {{ request()->routeIs('getruangan') ? 'active' : '' }}">
                         <a href="{{ route('getruangan') }}">
                             <i class="fas fa-door-open"></i>
                             <p>Ruangan</p>
                         </a>
                     </li>

                     {{-- Dosen --}}
                     <li class="nav-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                         <a href="{{ route('dosen.index') }}">
                             <i class="fas fa-chalkboard-teacher"></i>
                             <p>Dosen</p>
                         </a>
                     </li>

                     {{-- Mahasiswa --}}
                     <li class="nav-item {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                         <a href="{{ route('mahasiswa.index') }}">
                             <i class="fas fa-user-graduate"></i>
                             <p>Mahasiswa</p>
                         </a>
                     </li>

                     {{-- Matakuliah --}}
                     <li class="nav-item {{ request()->routeIs('matakuliah.*') ? 'active' : '' }}">
                         <a href="{{ route('matakuliah.index') }}">
                             <i class="fas fa-book"></i>
                             <p>Matakuliah</p>
                         </a>
                     </li>
                     {{-- Pengampu --}}
                     <li class="nav-item {{ request()->routeIs('pengampu.*') ? 'active' : '' }}">
                         <a href="{{ route('pengampu.index') }}">
                             <i class="fas fa-user-check"></i>
                             <p>Pengampu</p>
                         </a>
                     </li>

                     {{-- Jadwal Kuliah --}}
                     <li class="nav-item {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                         <a href="{{ route('jadwal.index') }}">
                             <i class="fas fa-calendar-alt"></i>
                             <p>Jadwal Kuliah</p>
                         </a>
                     </li>


                     <li class="nav-item {{ request()->routeIs('krs.index') ? 'active' : '' }}">
                         <a href="{{ route('krs.index') }}">
                             <i class="fas fa-calendar-alt"></i>
                             <p>KRS</p>
                         </a>
                     </li>

                     <li class="nav-item {{ request()->routeIs('admin.presensi.index') ? 'active' : '' }}">
                         <a href="{{ route('admin.presensi.index') }}">
                             <i class="fas fa-clipboard-list"></i>
                             <p>Presensi</p>
                         </a>
                 @endif


                 {{-- dosen --}}
                 @if (auth()->user()->role == 'dosen')
                     <li class="nav-item {{ request()->routeIs('dashboard_dosen') ? 'active' : '' }}">
                         <a href="{{ route('dashboard_dosen') }}">
                             <i class="fas fa-home"></i>
                             <p>Dashboard</p>
                         </a>
                     </li>
                     <li class="nav-item {{ request()->routeIs('jadwal_dosen') ? 'active' : '' }}">
                         <a href="{{ route('jadwal_dosen') }}">
                             <i class="fas fa-calendar-alt"></i>
                             <p>Jadwal Kuliah</p>
                         </a>
                     </li>

                     {{-- matakuliah --}}
                     <li class="nav-item {{ request()->routeIs('matakuliah_dosen') ? 'active' : '' }}">
                         <a href="{{ route('matakuliah_dosen') }}">
                             <i class="fas fa-book"></i>
                             <p>Matakuliah</p>
                         </a>
                     </li>

                     {{-- presensi --}}
                     <li class="nav-item {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
                         <a href="{{ route('presensi.index') }}">
                             <i class="fas fa-clipboard-list"></i>
                             <p>Presensi</p>
                         </a>
                 @endif



                 {{-- Mahasiswa --}}
                 @if (auth()->user()->role == 'mahasiswa')
                     <li class="nav-item {{ request()->routeIs('dashboard_mahasiswa') ? 'active' : '' }}">
                         <a href="{{ route('dashboard_mahasiswa') }}">
                             <i class="fas fa-home"></i>
                             <p>Dashboard</p>
                         </a>
                     </li>

                     <li class="nav-item {{ request()->routeIs('jadwal_mhs') ? 'active' : '' }}">
                         <a href="{{ route('jadwal_mhs') }}">
                             <i class="fas fa-book"></i>
                             <p>Jadwal Kuliah</p>
                         </a>
                     </li>
                     <li class="nav-item {{ request()->routeIs('krs_mhs') ? 'active' : '' }}">
                         <a href="{{ route('krs_mhs') }}">
                             <i class="fas fa-book"></i>
                             <p>KRS</p>
                         </a>
                     </li>
                     {{-- buatkan di ini presensi-mahasiswa --}}
                     <li class="nav-item {{ request()->routeIs('presensi.mhs') ? 'active' : '' }}">
                         <a href="{{ route('presensi.mhs') }}">
                             <i class="fas fa-clipboard-list"></i>
                             <p>Presensi</p>
                         </a>
                 @endif

             </ul>

         </div>
     </div>
 </div>
