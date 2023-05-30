<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item  ">
            <a class="nav-link {{ Request::is('home') ? ' ' : 'collapsed' }}" href="/home">
                <i class="bi bi-grid"></i>
                <span>Home</span>
            </a>
        </li><!-- End Home Nav -->


        <li class="nav-item ">
            <a class="nav-link {{ Request::is('absensi') ? ' ' : 'collapsed' }} " href="/absensi">
                <i class="bi bi-clock-history"></i>
                <span>Lihat Absen</span>
            </a>
        </li><!-- End History Page Nav -->

        <li class="nav-item">
            <a class="nav-link {{ Request::is('user') ? ' ' : 'collapsed' }}" href="/user">
                <i class="bi bi-person-plus"></i>
                <span>Tambah User</span>
            </a>
        </li><!-- End Tambah User Nav -->

        <li class="nav-item">
            <a class="nav-link {{ Request::is('lab') ? ' ' : 'collapsed' }}" href="/lab">
                <i class="bi bi-door-open"></i>
                <span>Tambah Lab</span>
            </a>
        </li><!-- End Tambah Lab Nav -->

        <li class="nav-item">
            <a class="nav-link {{ Request::is('matkul') ? ' ' : 'collapsed' }}" href="/matkul">
                <i class="bi bi-book"></i>
                <span>Tambah Mata Kuliah</span>
            </a>
        </li><!-- End Tambah Mata Kuliah Nav -->

        <li class="nav-item">
            <a class="nav-link {{ Request::is('jadwal') ? ' ' : 'collapsed' }}" href="/jadwal">
                <i class="bi bi-calendar-check"></i>
                <span>Tambah Jadwal</span>
            </a>
        </li><!-- End Tambah Jadwal Nav -->

        <li class="nav-item">
            <a class="nav-link {{ Request::is('lokasi') ? ' ' : 'collapsed' }}" href="/lokasi">
                <i class="bi bi-geo-alt"></i>
                <span>Lokasi</span>
            </a>
        </li><!-- End Tambah Location Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" href="/logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </li><!-- End Logout Page Nav -->

    </ul>

</aside><!-- End Sidebar-->
