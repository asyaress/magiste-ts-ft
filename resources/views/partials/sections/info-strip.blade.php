{{-- Strip info singkat di bawah slider (Admin → Pengaturan Situs → Beranda) --}}
@php $be = $site['beranda']; @endphp
@if($be['info_show'] === '1' && !empty($be['info']))
    <section class="info-strip">
        <div class="container">
            <div class="info-strip__grid" style="--cols: {{ count($be['info']) }}">
                @foreach($be['info'] as $it)
                    @php $tag = $it['url'] ? 'a' : 'div'; @endphp
                    <{{ $tag }} class="info-strip__item" @if($it['url']) href="{{ $it['url'] }}" @if(\App\Models\HeroSlide::isExternal($it['url'])) target="_blank" rel="noopener" @endif @endif>
                        <span class="info-strip__icon"><i class="fa {{ $it['icon'] ?: 'fa-check-circle' }}"></i></span>
                        <span class="info-strip__text"><b>{{ $it['value'] }}</b>@if($it['label'])<small>{{ $it['label'] }}</small>@endif</span>
                    </{{ $tag }}>
                @endforeach
            </div>
        </div>
    </section>
@endif
