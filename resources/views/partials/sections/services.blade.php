<!-- Start Visi & Misi Area (diatur dari Admin → Pengaturan Situs → Visi & Misi) -->
@php $vm = $site['visi_misi']; @endphp
<section class="service-style2-area bg_white" id="visi-misi">
    <div class="parallax-scene parallax-scene-5">
        <div data-depth="0.20" class="parallax-layer shape">
            <div class="shape1">
                <img loading="lazy" decoding="async" class="paroller" src="{{ asset('assets/images/shape/shape-bg-1.png') }}" alt="">
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="service-style2_top_box">
                    <div class="sec-title">
                        @if($vm['subtitle'])<div class="sub-title"><h5>{{ $vm['subtitle'] }}</h5></div>@endif
                        <h2>{{ $vm['title'] }}@if($vm['title_highlight'])<br> <span>{{ $vm['title_highlight'] }}</span>@endif</h2>
                    </div>
                    <div class="text_box">
                        <div class="top">
                            <p><strong>Visi:</strong> {{ $vm['visi'] }}</p>
                        </div>
                        @if($vm['misi_intro'])
                            <div class="bottom">
                                <p><strong>Misi:</strong> {{ $vm['misi_intro'] }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach($vm['misi'] as $i => $m)
                <div class="col-xl-4 col-lg-6 col-md-6 wow {{ $i % 3 === 2 ? 'fadeInRight' : 'fadeInLeft' }}" data-wow-delay="{{ ($i % 3 === 1) ? 150 : 0 }}ms" data-wow-duration="1500ms">
                    <div class="single-service-style2 text-center" id="misi-{{ $i + 1 }}">
                        <div class="icon-holder">
                            <span class="{{ $m['icon'] ?: 'flaticon-architect' }}" aria-hidden="true"></span>
                        </div>
                        <div class="text-holder">
                            <h3>{{ $m['title'] }}</h3>
                            @if($m['text'])<p>{{ $m['text'] }}</p>@endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- End Visi & Misi Area -->
