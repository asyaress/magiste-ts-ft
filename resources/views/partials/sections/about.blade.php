<!--Start About Area (diatur dari Admin → Pengaturan Situs → Tentang & Statistik) -->
@php $ab = $site['tentang']; @endphp
<section class="about-style3-area about-style4-area" id="tentang-program">
    <div class="container">
        <div class="row">
            <div class="col-xl-5">
                <div class="about-style3-content-box about-style4-content-box text-right-rtl">
                    <div class="text-holder">
                        <div class="sec-title">
                            @if($ab['subtitle'])<div class="sub-title"><h5>{{ $ab['subtitle'] }}</h5></div>@endif
                            <h2>{!! nl2br(e($ab['title'])) !!}</h2>
                        </div>
                        <div class="inner-content">
                            @if($ab['lead'])<h3>{{ $ab['lead'] }}</h3>@endif
                            @if(!empty($ab['stats']))
                                <ul class="bgclr1 about-stats">
                                    @foreach($ab['stats'] as $st)
                                        <li><span>{{ $st['display'] }}</span> {{ $st['label'] }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-7">
                <div class="about-style4-img-box">
                    <div class="inner">
                        <img src="{{ \App\Models\SiteSetting::asset($ab['image_path']) }}" loading="lazy" decoding="async"
                            alt="Aktivitas akademik Magister Teknik Sipil UNMUL">
                    </div>
                    <div class="shape-box1 bgclr1 wow slideInRight" data-wow-delay="100ms" data-wow-duration="3500ms"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About Area-->
