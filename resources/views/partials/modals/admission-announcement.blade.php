{{--
    Popup pengumuman (diatur di Admin → Popup Pengumuman).
    Ukuran kotak mengikuti gambar: poster tegak, landscape, maupun persegi tampil utuh
    tanpa terpotong dan tanpa ruang kosong, dibatasi tinggi & lebar layar.
--}}
@if(!empty($activeAdmissionAnnouncement) && request()->routeIs('dashboard'))
    @php
        $popup = $activeAdmissionAnnouncement;
        $btnText = $popup->button_text ?: 'Selengkapnya';
        $hasBtn = (bool) $popup->button_url;
        $ext = $hasBtn && \App\Models\HeroSlide::isExternal($popup->button_url);
        $key = 'popup-' . $popup->id . '-' . optional($popup->updated_at)->timestamp;
    @endphp

    <div class="ann-pop" id="annPop" role="dialog" aria-modal="true" aria-labelledby="annPopTitle" data-key="{{ $key }}" hidden>
        <div class="ann-pop__box {{ $popup->image_url ? 'has-img' : 'no-img' }}">
            <button type="button" class="ann-pop__x" data-ann-close aria-label="Tutup pengumuman">&times;</button>

            @if($popup->image_url)
                <figure class="ann-pop__media">
                    @if($hasBtn)<a href="{{ $popup->button_url }}" @if($ext) target="_blank" rel="noopener" @endif>@endif
                        <img src="{{ $popup->image_url }}" alt="{{ $popup->image_alt ?: $popup->title }}" decoding="async">
                    @if($hasBtn)</a>@endif
                </figure>
                <h2 id="annPopTitle" class="sr-only">{{ $popup->title }}</h2>
            @else
                <div class="ann-pop__text">
                    <span class="ann-pop__kicker">Pengumuman</span>
                    <h2 id="annPopTitle">{{ $popup->title }}</h2>
                    @if($popup->subtitle)<p>{{ $popup->subtitle }}</p>@endif
                </div>
            @endif

            <div class="ann-pop__bar">
                @if($popup->image_url && $popup->subtitle)<span class="ann-pop__cap">{{ $popup->subtitle }}</span>@endif
                <div class="ann-pop__actions">
                    <button type="button" class="ann-pop__later" data-ann-close>Nanti saja</button>
                    @if($hasBtn)
                        <a href="{{ $popup->button_url }}" class="ann-pop__cta" @if($ext) target="_blank" rel="noopener" @endif>{{ $btnText }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Gaya ditulis langsung: partial ini dirender setelah stack styles di <head> --}}
        <style>
            .ann-pop{position:fixed;inset:0;z-index:100000;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(10,15,24,.72);backdrop-filter:blur(3px);opacity:0;transition:opacity .25s ease}
            .ann-pop[hidden]{display:none}
            .ann-pop.is-open{opacity:1}
            .ann-pop__box{position:relative;display:flex;flex-direction:column;max-width:min(1100px,100%);max-height:calc(100vh - 32px);max-height:calc(100dvh - 32px);background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.45);transform:translateY(12px) scale(.98);transition:transform .25s ease}
            .ann-pop.is-open .ann-pop__box{transform:none}
            .ann-pop__box.no-img{width:520px}
            /* Gambar menentukan ukuran kotak; tinggi bilah bawah (±64px) disisihkan agar tidak terpotong */
            .ann-pop__media{margin:0;line-height:0;background:#0f141d;min-height:0;flex:0 1 auto;display:flex;justify-content:center}
            .ann-pop__media a{display:block;line-height:0}
            .ann-pop__media img{display:block;width:auto;height:auto;max-width:min(1100px,calc(100vw - 32px));max-height:calc(100vh - 32px - 64px);max-height:calc(100dvh - 32px - 64px);object-fit:contain}
            .ann-pop__x{position:absolute;top:10px;right:10px;z-index:2;width:38px;height:38px;border:0;border-radius:50%;background:rgba(15,23,42,.72);color:#fff;font-size:24px;line-height:1;display:grid;place-items:center;cursor:pointer;transition:background .2s}
            .ann-pop__x:hover,.ann-pop__x:focus-visible{background:#0f172a;outline:none;box-shadow:0 0 0 3px rgba(255,255,255,.5)}
            .ann-pop__box.no-img .ann-pop__x{background:#f1f5f9;color:#0f172a}
            .ann-pop__text{padding:40px 32px 8px}
            .ann-pop__kicker{display:inline-block;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#ff6b00;margin-bottom:10px}
            .ann-pop__text h2{font-size:28px;line-height:1.2;margin:0;color:#0f172a;text-transform:none}
            .ann-pop__text p{margin:12px 0 0;color:#475569;font-size:16px;line-height:1.65}
            .ann-pop__bar{flex:0 0 auto;display:flex;align-items:center;justify-content:flex-end;gap:12px;padding:12px 16px;background:#fff;border-top:1px solid #eef1f4;min-height:64px}
            .ann-pop__box.no-img .ann-pop__bar{border-top:0;padding:16px 32px 28px;justify-content:flex-start}
            .ann-pop__cap{flex:1 1 auto;min-width:0;color:#475569;font-size:14px;line-height:1.4;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
            .ann-pop__actions{display:flex;align-items:center;gap:8px;flex:0 0 auto}
            .ann-pop__later{border:1px solid #e2e8f0;background:#fff;color:#334155;font-weight:600;font-size:14px;border-radius:8px;padding:9px 16px;cursor:pointer}
            .ann-pop__later:hover{background:#f8fafc}
            .ann-pop__cta{display:inline-flex;align-items:center;gap:8px;background:#ff6b00;color:#fff;font-weight:700;font-size:14px;border-radius:8px;padding:10px 18px;white-space:nowrap}
            .ann-pop__cta:hover{background:#e55f00;color:#fff;text-decoration:none}
            body.ann-pop-open{overflow:hidden}
            @media (max-width:575px){
                .ann-pop{padding:10px}
                .ann-pop__box{max-height:calc(100dvh - 20px);border-radius:12px}
                .ann-pop__media img{max-width:calc(100vw - 20px);max-height:calc(100dvh - 20px - 112px)}
                .ann-pop__bar{flex-wrap:wrap;min-height:0}
                .ann-pop__cap{flex-basis:100%;white-space:normal}
                .ann-pop__actions{width:100%}
                .ann-pop__actions>*{flex:1;text-align:center;justify-content:center}
                .ann-pop__text{padding:34px 20px 4px}
                .ann-pop__text h2{font-size:23px}
                .ann-pop__box.no-img .ann-pop__bar{padding:14px 20px 20px}
            }
            @media (prefers-reduced-motion:reduce){.ann-pop,.ann-pop__box{transition:none}}
        </style>

    @push('scripts')
        <script>
            (function () {
                var pop = document.getElementById('annPop');
                if (!pop) return;
                var storeKey = 'annPopSeen', key = pop.dataset.key;
                try { if (sessionStorage.getItem(storeKey) === key) return; } catch (e) {}
                var last = null, img = pop.querySelector('img');

                function open() {
                    last = document.activeElement;
                    pop.hidden = false;
                    document.body.classList.add('ann-pop-open');
                    requestAnimationFrame(function () { pop.classList.add('is-open'); });
                    (pop.querySelector('.ann-pop__x')).focus({ preventScroll: true });
                    try { sessionStorage.setItem(storeKey, key); } catch (e) {}
                }
                function close() {
                    pop.classList.remove('is-open');
                    document.body.classList.remove('ann-pop-open');
                    setTimeout(function () { pop.hidden = true; }, 250);
                    if (last && last.focus) last.focus({ preventScroll: true });
                }
                pop.querySelectorAll('[data-ann-close]').forEach(function (b) { b.addEventListener('click', close); });
                pop.addEventListener('click', function (e) { if (e.target === pop) close(); });
                document.addEventListener('keydown', function (e) {
                    if (pop.hidden) return;
                    if (e.key === 'Escape') close();
                    if (e.key === 'Tab') { // fokus tetap di dalam popup
                        var f = pop.querySelectorAll('a[href],button'), first = f[0], end = f[f.length - 1];
                        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); end.focus(); }
                        else if (!e.shiftKey && document.activeElement === end) { e.preventDefault(); first.focus(); }
                    }
                });

                // Tampilkan setelah gambar siap agar ukuran kotak langsung pas (maks. tunggu 4 detik)
                var shown = false, go = function () { if (!shown) { shown = true; setTimeout(open, 400); } };
                if (!img || img.complete) go(); else { img.addEventListener('load', go); img.addEventListener('error', go); setTimeout(go, 4000); }
            })();
        </script>
    @endpush
@endif
