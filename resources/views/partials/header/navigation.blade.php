<!--Start Header-->
<div class="header-bottom header-bottom-style4">
    <div class="container">
        <div class="outer-box clearfix">

            <div class="header-bottom_left pull-left">
                <div class="nav-outer style1 clearfix">
                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler">
                        <div class="inner">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </div>
                    </div>
                    <!-- Main Menu -->
                    <nav class="main-menu style1 navbar-expand-md navbar-light">
                        <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                            <ul class="navigation clearfix">
                                @php
                                    $navOn = fn (...$names) => request()->routeIs(...$names) ? 'current' : '';
                                @endphp
                                <li class="{{ $navOn('dashboard') }}"><a href="{{ route('dashboard') }}">Beranda</a></li>

                                <li class="dropdown {{ $navOn('about.index', 'teams.index', 'struktur.index', 'akreditasi.index') }}">
                                    <a href="#">Profil</a>
                                    <ul>
                                        <li><a href="{{ route('about.index') }}">Tentang Program</a></li>
                                        <li><a href="{{ route('dashboard') }}#visi-misi">Visi &amp; Misi</a></li>
                                        <li><a href="{{ route('teams.index') }}">Dosen &amp; Tenaga Kependidikan</a></li>
                                        <li><a href="{{ route('struktur.index') }}">Struktur Organisasi</a></li>
                                        <li><a href="{{ route('akreditasi.index') }}">Akreditasi</a></li>
                                    </ul>
                                </li>

                                <li class="dropdown {{ $navOn('kurikulum.index', 'mata-kuliah.index', 'jadwal.index', 'kalender.index') }}">
                                    <a href="#">Akademik</a>
                                    <ul>
                                        <li><a href="{{ route('kurikulum.index') }}">Kurikulum</a></li>
                                        <li><a href="{{ route('mata-kuliah.index') }}">Mata Kuliah</a></li>
                                        <li><a href="{{ route('jadwal.index') }}">Jadwal Perkuliahan</a></li>
                                        <li><a href="{{ route('kalender.index') }}">Kalender Akademik</a></li>
                                        <li><a href="{{ route('dashboard') }}#alur-pendaftaran-s2-sipil">Alur Pendaftaran</a></li>
                                    </ul>
                                </li>

                                <li class="dropdown {{ $navOn('penelitiandanpengabdian.index', 'kerjasama.index', 'riset.index') }}">
                                    <a href="#">Riset &amp; Kerjasama</a>
                                    <ul>
                                        <li><a href="{{ route('riset.index') }}">Topik Riset &amp; Tesis</a></li>
                                        <li><a href="{{ route('penelitiandanpengabdian.index') }}">Penelitian &amp; Pengabdian</a></li>
                                        <li><a href="{{ route('kerjasama.index') }}">Kerjasama</a></li>
                                    </ul>
                                </li>

                                <li class="dropdown {{ $navOn('jurnal.index', 'buku.index', 'hki.index') }}">
                                    <a href="#">Publikasi</a>
                                    <ul>
                                        <li><a href="{{ route('jurnal.index') }}">Jurnal &amp; Sitasi</a></li>
                                        <li><a href="{{ route('buku.index') }}">Buku</a></li>
                                        <li><a href="{{ route('hki.index') }}">HKI</a></li>
                                    </ul>
                                </li>

                                <li class="{{ $navOn('berita.*', 'galeri.index') }} dropdown">
                                    <a href="{{ route('berita.index') }}">Berita</a>
                                    <ul>
                                        <li><a href="{{ route('berita.index') }}">Berita &amp; Kegiatan</a></li>
                                        <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </nav>

                    <!-- Main Menu End-->
                </div>
            </div>

            <div class="header-bottom_right pull-right">
                <div class="header-bottom_right__btn_style2 style2instyle3">
                    <a href="#kontak" title="Kontak"><span class="flaticon-right-arrow-1 right-arrow"></span></a>
                </div>
            </div>

        </div>
    </div>
</div>
<!--End header-->
