<!--Start Alur Pendaftaran Area (diatur dari Admin → Alur Pendaftaran) -->
@php $al = $site['alur']; $steps = $faqs ?? collect(); @endphp
@if($steps->isNotEmpty())
<section class="faq-style1-area" id="alur-pendaftaran-s2-sipil">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="faq-style1-image-box">
                    <div class="inner clearfix">
                        <img loading="lazy" decoding="async" src="{{ \App\Models\SiteSetting::asset($al['image_path']) }}"
                            alt="{{ $al['title'] }}">
                    </div>
                </div>
            </div>

            <div class="col-xl-6 text-right-rtl">
                <div class="faq-style1-content">
                    <div class="sec-title">
                        @if($al['subtitle'])<div class="sub-title"><h5>{{ $al['subtitle'] }}</h5></div>@endif
                        <h2>{{ $al['title'] }}@if($al['title_highlight'])<br><span>{{ $al['title_highlight'] }}</span>@endif</h2>
                    </div>

                    <div class="accordion-box">
                        @foreach($steps as $i => $step)
                            <div class="accordion accordion-block">
                                <div class="accord-btn {{ $loop->first ? 'active' : '' }}">
                                    <h4><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span> {{ $step->question }}</h4>
                                </div>
                                <div class="accord-content {{ $loop->first ? 'collapsed' : '' }}">
                                    {!! $step->answer !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
<!--End Alur Pendaftaran Area-->
