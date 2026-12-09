<!--Start footer area -->
@php $k = $site['kontak']; $so = array_filter($site['sosial']); $ft = $site['footer']; $wa = \App\Models\SiteSetting::waLink($k['whatsapp']); @endphp
<footer class="footer-area" id="kontak">
    <!--Start Footer-->
    <div class="footer">
        <div class="container">
            <div class="row text-right-rtl">

                <!-- 1) Logo & Tentang Prodi -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                    <div class="single-footer-widget marbtm wow animated fadeInUp" data-wow-delay="0.1s">
                        <div class="our-company-info">
                            <div class="footer-logo">
                                <a href="{{ url('/') }}">
                                    <img loading="lazy" decoding="async" src="{{ asset('assets/images/logots.jpg') }}" alt="Footer Logo"
                                        title="Logo">
                                </a>
                            </div>
                            <div class="text-box">
                                <p>{{ $ft['about'] }}</p>
                            </div>
                            @if($so)
                            <div class="footer-social-links">
                                <ul class="social-links-style1">
                                    @foreach(['facebook' => 'fa-facebook', 'twitter' => 'fa-twitter', 'linkedin' => 'fa-linkedin', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube-play'] as $net => $ic)
                                        @if(!empty($so[$net]))
                                            <li><a href="{{ $so[$net] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}"><i class="fa {{ $ic }}" aria-hidden="true"></i></a></li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2) Profil -->
                <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 wow animated fadeInUp" data-wow-delay="0.3s">
                    <div class="single-footer-widget martop marbtm">
                        <div class="title">
                            <h3>Profil</h3>
                        </div>
                        <ul class="footer-widget-links1">
                            <li><a href="{{ url('/') }}#visi-misi"><i class="fa fa-angle-right"></i>Visi &amp; Misi</a></li>
                            <li><a href="{{ route('riset.index') }}"><i class="fa fa-angle-right"></i>Fokus Riset</a></li>
                            <li><a href="{{ route('kurikulum.index') }}"><i class="fa fa-angle-right"></i>Kurikulum</a></li>
                            <li><a href="{{ route('teams.index') }}"><i class="fa fa-angle-right"></i>Tim Dosen</a></li>
                        </ul>
                    </div>
                </div>

                <!-- 3) Pendaftaran -->
                <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 wow animated fadeInUp" data-wow-delay="0.5s">
                    <div class="single-footer-widget martop marbtm">
                        <div class="title">
                            <h3>Pendaftaran</h3>
                        </div>
                        <ul class="footer-widget-links1">
                            <li><a href="https://pmb.unmul.ac.id/" target="_blank" rel="noopener">Portal PMB UNMUL</a>
                            </li>
                            <li><a href="https://tiny.cc/form_MS2TS/" target="_blank" rel="noopener">Formulir
                                    Pendaftaran Magister</a></li>
                            <li><a href="{{ url('/') }}#alur-pendaftaran-s2-sipil">Alur Pendaftaran</a></li>
                            <li><a href="{{ url('/') }}#alur-pendaftaran-s2-sipil">Biaya UKT &amp; Pendaftaran</a></li>
                        </ul>
                    </div>
                </div>

                <!-- 4) Akademik -->
                <div class="col-xl-2 col-lg-6 col-md-6 col-sm-12 wow animated fadeInUp" data-wow-delay="0.7s">
                    <div class="single-footer-widget martop">
                        <div class="title">
                            <h3>Akademik</h3>
                        </div>
                        <ul class="footer-widget-links1">
                            <li><a href="{{ route('jadwal.index') }}">Jadwal Perkuliahan</a></li>
                            <li><a href="{{ route('kalender.index') }}">Kalender Akademik</a></li>
                            <li><a href="{{ route('mata-kuliah.index') }}">Mata Kuliah</a></li>
                            <li><a href="{{ route('berita.index') }}">Berita &amp; Kegiatan</a></li>
                        </ul>
                    </div>
                </div>

                <!-- 5) Kontak & Alamat -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 wow animated fadeInUp" data-wow-delay="0.8s">
                    <div class="single-footer-widget martop pdtop">
                        <div class="title">
                            <h3>Kontak &amp; Lokasi</h3>
                        </div>
                        <address class="mb-2">
                            @if($k['institution'])<strong>{{ $k['institution'] }}</strong><br>@endif
                            {{ $k['address_line1'] }}@if($k['address_line2'])<br>{{ $k['address_line2'] }}@endif
                            @if($k['maps_url'])<br><a href="{{ $k['maps_url'] }}" target="_blank" rel="noopener">Lihat di Google Maps</a>@endif
                        </address>
                        @if($k['ruang_kuliah'] || $k['ruang_akademik'])
                            <p class="mb-2">
                                @if($k['ruang_kuliah'])<strong>Ruang Perkuliahan:</strong> {{ $k['ruang_kuliah'] }}<br>@endif
                                @if($k['ruang_akademik'])<strong>Ruang Akademik Prodi:</strong> {{ $k['ruang_akademik'] }}@endif
                            </p>
                        @endif
                        <p class="mb-1">
                            @if($wa)WA: <a href="{{ $wa }}" target="_blank" rel="noopener">{{ $k['whatsapp'] }}</a><br>@endif
                            @if($k['email'])Email: <a href="mailto:{{ $k['email'] }}">{{ $k['email'] }}</a>@endif
                        </p>
                        @if($ft['note'])<small class="text-muted d-block">{{ $ft['note'] }}</small>@endif
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--End Footer-->
</footer>
<!--End footer area -->
