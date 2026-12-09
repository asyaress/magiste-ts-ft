<!-- Start Main Slider (diatur dari Admin → Slider Beranda) -->
@php $slides = $heroSlides ?? collect(); @endphp
@if($slides->isNotEmpty())
<section class="main-slider style4">
    <div class="slider-box">
        <div class="banner-carousel owl-theme owl-carousel">
            @foreach($slides as $slide)
                <div class="slide">
                    <div class="image-layer" style="background-image: url('{{ $slide->image_url }}');"></div>
                    <div class="auto-container">
                        <div class="content">
                            @if($slide->sub_title)
                                <div class="sub-title"><h4>{{ $slide->sub_title }}</h4></div>
                            @endif
                            <div class="big-title">
                                <h2>{!! nl2br(e($slide->title)) !!}</h2>
                            </div>
                            @if($slide->text)
                                <h3>{{ $slide->text }}</h3>
                            @endif
                            @if($slide->btn1_text || $slide->btn2_text)
                                <div class="btns-box">
                                    @foreach([['btn1', 'left', 'btn-one style2'], ['btn2', 'right', 'btn-one']] as [$b, $side, $cls])
                                        @if($slide->{$b . '_text'})
                                            @php $u = $slide->{$b . '_url'} ?: '#'; @endphp
                                            <div class="{{ $side }}">
                                                <a class="{{ $cls }}" href="{{ $u }}" @if(\App\Models\HeroSlide::isExternal($u)) target="_blank" rel="noopener" @endif>
                                                    <span class="txt">{{ $slide->{$b . '_text'} }}<i class="flaticon-right-arrow-1 arrow1"></i></span>
                                                </a>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- End Main Slider -->
