{{-- Ajakan mendaftar sebelum footer + tombol WhatsApp melayang --}}
@php
    $be = $site['beranda'];
    $wa = \App\Models\SiteSetting::waLink($site['kontak']['whatsapp']);
    $waMsg = $wa ? $wa . '?text=' . rawurlencode($be['wa_message'] ?: 'Halo admin S2 Teknik Sipil UNMUL') : null;
@endphp
@if($be['cta_show'] === '1' && $be['cta_title'])
    <section class="cta-daftar">
        <div class="container">
            <div class="cta-daftar__box">
                <div class="cta-daftar__text">
                    <h2>{{ $be['cta_title'] }}</h2>
                    @if($be['cta_text'])<p>{{ $be['cta_text'] }}</p>@endif
                </div>
                <div class="cta-daftar__btns">
                    @if($be['cta_btn_text'] && $be['cta_btn_url'])
                        <a class="cta-btn cta-btn--light" href="{{ $be['cta_btn_url'] }}" @if(\App\Models\HeroSlide::isExternal($be['cta_btn_url'])) target="_blank" rel="noopener" @endif>{{ $be['cta_btn_text'] }} <i class="fa fa-arrow-right"></i></a>
                    @endif
                    @if($waMsg)
                        <a class="cta-btn cta-btn--ghost" href="{{ $waMsg }}" target="_blank" rel="noopener"><i class="fa fa-whatsapp"></i> Tanya via WhatsApp</a>
                    @else
                        <a class="cta-btn cta-btn--ghost" href="{{ url('/') }}#alur-pendaftaran-s2-sipil">Lihat alur pendaftaran</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
@if($be['wa_float'] === '1' && $waMsg)
    <a class="wa-float" href="{{ $waMsg }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp admin prodi">
        <i class="fa fa-whatsapp"></i><span>Tanya admin</span>
    </a>
@endif
