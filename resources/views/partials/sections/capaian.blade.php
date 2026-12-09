{{-- Capaian Tri Dharma: angka otomatis dari Kinerja & Publikasi + Dosen --}}
@php
    $be = $site['beranda'];
    $c = \Illuminate\Support\Facades\Cache::remember('site:capaian', 3600, fn () => \App\Models\Publication::counts() + [
        'dosen' => \App\Models\Teacher::where('is_active', true)->count(),
    ]);
    $tiles = array_filter([
        ['n' => $c['dosen'], 'l' => 'Dosen pengajar', 'i' => 'fa-users', 'u' => route('teams.index')],
        ['n' => $c['penelitian'], 'l' => 'Penelitian', 'i' => 'fa-flask', 'u' => route('penelitiandanpengabdian.index')],
        ['n' => $c['pengabdian'], 'l' => 'Pengabdian masyarakat', 'i' => 'fa-heart', 'u' => route('penelitiandanpengabdian.index')],
        ['n' => $c['jurnal'], 'l' => 'Publikasi jurnal', 'i' => 'fa-file-text-o', 'u' => route('jurnal.index')],
        ['n' => $c['sitasi'], 'l' => 'Total sitasi', 'i' => 'fa-quote-right', 'u' => route('jurnal.index')],
        ['n' => $c['buku'] + $c['hki'], 'l' => 'Buku & HKI', 'i' => 'fa-book', 'u' => route('buku.index')],
    ], fn ($t) => $t['n'] > 0);
@endphp
@if($be['capaian_show'] === '1' && count($tiles) >= 3)
    <section class="capaian-area" id="capaian">
        <div class="container">
            <div class="sec-title text-center">
                @if($be['capaian_subtitle'])<div class="sub-title"><h5>{{ $be['capaian_subtitle'] }}</h5></div>@endif
                @if($be['capaian_title'])<h2>{{ $be['capaian_title'] }}</h2>@endif
            </div>
            <div class="capaian-grid" data-n="{{ count($tiles) }}">
                @foreach($tiles as $t)
                    <a class="capaian-tile" href="{{ $t['u'] }}">
                        <span class="capaian-ic"><i class="fa {{ $t['i'] }}"></i></span>
                        <b data-countup="{{ $t['n'] }}">{{ $t['n'] }}</b>
                        <span>{{ $t['l'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
