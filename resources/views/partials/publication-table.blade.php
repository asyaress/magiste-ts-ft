{{-- Tabel Kinerja & Publikasi. Param: $type, $title (opsional) --}}
@php
    use App\Models\Publication;
    $items = Publication::active()->where('type', $type)->ordered()->get();
    $cfg = Publication::TYPES[$type];
    $has = fn ($f) => in_array($f, $cfg['fields'], true);
    $years = $items->pluck('year')->filter()->unique()->sortDesc()->values();
    $summary = Publication::summary($type, $items);
    $uid = 'pub-' . $type . '-' . substr(md5(uniqid()), 0, 5);
@endphp
<div class="pub-block" id="{{ $uid }}" data-pub>
    <div class="pub-head">
        <h3><i class="fa fa-{{ ['penelitian' => 'flask', 'pengabdian' => 'users', 'kerjasama' => 'briefcase', 'jurnal' => 'file-text-o', 'buku' => 'book', 'hki' => 'certificate'][$type] ?? 'table' }}"></i> {{ $title ?: $cfg['label'] }}</h3>
        <div class="pub-stats">
            @foreach($summary as $s)
                <div class="pub-stat" @isset($s['hint']) title="Rumus: {{ $s['hint'] }}" @endisset>
                    <b>{{ $s['value'] }}</b><span>{{ $s['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @if($items->isEmpty())
        <div class="pub-empty">Data {{ strtolower(Publication::typeLabel($type, true)) }} sedang diperbarui.</div>
    @else
        <div class="pub-tools">
            <div class="pub-search">
                <i class="fa fa-search"></i>
                <input type="search" placeholder="Cari judul atau nama…" aria-label="Cari" data-pub-search>
            </div>
            @if($years->count() > 1)
                <select data-pub-year aria-label="Filter tahun">
                    <option value="">Semua tahun</option>
                    @foreach($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
                </select>
            @endif
            <span class="pub-count" data-pub-count>{{ $items->count() }} data</span>
        </div>

        <div class="pub-table-wrap">
            <table class="pub-table">
                <thead>
                    <tr>
                        <th class="c-no">No</th>
                        <th>{{ $type === 'kerjasama' ? 'Mitra / Kerjasama' : 'Judul' }}</th>
                        @if($has('authors'))<th>{{ Publication::fieldLabel($type, 'authors') }}</th>@endif
                        @if($has('activity'))<th>Bentuk Kegiatan</th>@endif
                        @if($has('field'))<th>Bidang</th>@endif
                        @if($has('level'))<th>Tingkat</th>@endif
                        @if($has('funding_source'))<th>Pendanaan</th>@endif
                        @if($has('students'))<th>Mahasiswa Terlibat</th>@endif
                        @if($has('citations'))<th class="c-num">Sitasi</th>@endif
                        @if($years->isNotEmpty())<th class="c-num">Tahun</th>@endif
                        <th class="c-link">Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $i => $p)
                        <tr data-year="{{ $p->year }}" data-text="{{ mb_strtolower($p->title . ' ' . $p->authors . ' ' . $p->students . ' ' . $p->funding_source . ' ' . $p->activity . ' ' . $p->field) }}">
                            <td class="c-no" data-label="No" data-no>{{ $i + 1 }}</td>
                            <td class="c-title" data-label="{{ $type === 'kerjasama' ? 'Mitra' : 'Judul' }}">
                                {{ $p->title }}
                                @if($p->benefit)<div class="pub-sub"><b>Manfaat:</b> {{ $p->benefit }}</div>@endif
                            </td>
                            @if($has('authors'))
                                <td data-label="{{ Publication::fieldLabel($type, 'authors') }}">
                                    @php $ppl = $p->listOf('authors'); @endphp
                                    @if(count($ppl) > 1 && in_array($type, ['penelitian', 'pengabdian']))
                                        <ul class="pub-list">@foreach($ppl as $nm)<li>{{ $nm }}</li>@endforeach</ul>
                                    @else{{ implode(', ', $ppl) ?: '—' }}@endif
                                </td>
                            @endif
                            @if($has('activity'))<td data-label="Bentuk kegiatan">{{ $p->activity ?: '—' }}</td>@endif
                            @if($has('field'))<td data-label="Bidang">{{ $p->field ?: '—' }}</td>@endif
                            @if($has('level'))<td data-label="Tingkat">@if($p->level)<span class="pub-badge">{{ $p->level }}</span>@else—@endif</td>@endif
                            @if($has('funding_source'))
                                <td data-label="Pendanaan" class="nowrap-md">
                                    @if($p->funding_source)<span class="pub-badge">{{ $p->funding_source }}</span>@endif
                                    @if($p->rupiah)<div class="pub-money">{{ $p->rupiah }}</div>@endif
                                    @if(!$p->funding_source && !$p->rupiah)—@endif
                                </td>
                            @endif
                            @if($has('students'))
                                <td data-label="Mahasiswa">
                                    @php $st = $p->listOf('students'); @endphp
                                    @if($st)<ul class="pub-list">@foreach($st as $nm)<li>{{ $nm }}</li>@endforeach</ul>@else<span class="pub-muted">—</span>@endif
                                </td>
                            @endif
                            @if($has('citations'))<td class="c-num" data-label="Sitasi"><b>{{ $p->citations ?? '—' }}</b></td>@endif
                            @if($years->isNotEmpty())<td class="c-num" data-label="Tahun">{{ $p->year ?: '—' }}</td>@endif
                            <td class="c-link" data-label="Bukti">
                                @if($p->link)<a href="{{ $p->link }}" target="_blank" rel="noopener" class="pub-btn">Lihat <i class="fa fa-external-link"></i></a>@else<span class="pub-muted">—</span>@endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pub-empty" data-pub-none style="display:none">Tidak ada data yang cocok.</div>
        </div>
    @endif
</div>

@once
    @push('styles')
        <style>
            .pub-block{background:#fff;border:1px solid #edf0f3;border-radius:14px;box-shadow:0 6px 24px rgba(16,24,40,.05);padding:24px;margin-bottom:8px}
            .pub-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;margin-bottom:18px}
            .pub-head h3{font-size:22px;margin:0;display:flex;align-items:center;gap:10px}
            .pub-head h3 .fa{width:40px;height:40px;border-radius:10px;display:inline-grid;place-items:center;background:#fff1e6;color:#ff6b00;font-size:18px}
            .pub-stats{display:flex;flex-wrap:wrap;gap:10px}
            .pub-stat{background:#f8fafc;border:1px solid #eef2f6;border-radius:10px;padding:8px 14px;min-width:110px;line-height:1.2}
            .pub-stat b{display:block;font-size:20px;color:#ff6b00}
            .pub-stat span{font-size:12px;color:#64748b}
            .pub-tools{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px}
            .pub-search{position:relative;flex:1 1 260px;max-width:420px}
            .pub-search .fa{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8}
            .pub-search input,.pub-tools select{width:100%;height:42px;border:1px solid #e2e8f0;border-radius:10px;padding:0 14px 0 38px;font-size:14px;background:#fff}
            .pub-tools select{width:auto;padding:0 12px}
            .pub-search input:focus,.pub-tools select:focus{outline:none;border-color:#ff6b00;box-shadow:0 0 0 3px rgba(255,107,0,.12)}
            .pub-count{margin-left:auto;color:#64748b;font-size:13px}
            .pub-table-wrap{overflow-x:auto}
            .pub-table{width:100%;border-collapse:collapse;font-size:14px}
            .pub-table th{background:#f8fafc;color:#334155;font-weight:700;text-align:left;padding:11px 12px;border-bottom:2px solid #e2e8f0;white-space:nowrap;font-size:13px}
            .pub-table td{padding:12px;border-bottom:1px solid #f1f5f9;vertical-align:top;color:#334155;line-height:1.5}
            .pub-table tbody tr:hover td{background:#fffaf5}
            .pub-table .c-no{width:46px;color:#94a3b8;text-align:center}
            .pub-table .c-num{text-align:center;white-space:nowrap}
            .pub-table .c-link{white-space:nowrap}
            .pub-table .c-title{font-weight:600;color:#0f172a;min-width:240px}
            .pub-sub{font-weight:400;color:#64748b;font-size:13px;margin-top:6px}
            .pub-list{margin:0;padding-left:16px}
            .pub-list li{margin:0 0 2px;list-style:disc}
            .pub-badge{display:inline-block;background:#fff1e6;color:#c2410c;border-radius:999px;padding:2px 10px;font-size:12px;font-weight:600}
            .pub-money{font-weight:600;margin-top:4px;white-space:nowrap}
            .pub-muted{color:#cbd5e1}
            .pub-btn{display:inline-flex;align-items:center;gap:6px;border:1px solid #fed7aa;color:#ea580c;border-radius:8px;padding:5px 12px;font-size:13px;font-weight:600}
            .pub-btn:hover{background:#ff6b00;border-color:#ff6b00;color:#fff}
            .pub-empty{text-align:center;color:#94a3b8;padding:30px 10px}
            @media (max-width:767px){
                .pub-block{padding:16px}
                .pub-table thead{display:none}
                .pub-table,.pub-table tbody,.pub-table tr,.pub-table td{display:block;width:100%}
                .pub-table tr{border:1px solid #eef2f6;border-radius:12px;margin-bottom:12px;padding:6px 4px}
                .pub-table td{border:0;padding:6px 10px 6px 112px;position:relative;text-align:left!important;min-height:32px}
                .pub-table td::before{content:attr(data-label);position:absolute;left:10px;top:8px;width:94px;font-size:12px;color:#94a3b8;font-weight:600}
                .pub-table td.c-no{display:none}
                .pub-table .c-title{min-width:0}
                .pub-count{margin-left:0}
            }
        </style>
    @endpush
    @push('scripts')
        <script>
            document.querySelectorAll('[data-pub]').forEach(function (box) {
                var q = box.querySelector('[data-pub-search]'), yr = box.querySelector('[data-pub-year]'),
                    rows = box.querySelectorAll('tbody tr'), cnt = box.querySelector('[data-pub-count]'), none = box.querySelector('[data-pub-none]');
                if (!q) return;
                function run() {
                    var t = q.value.trim().toLowerCase(), y = yr ? yr.value : '', n = 0;
                    rows.forEach(function (r) {
                        var ok = (!t || r.dataset.text.indexOf(t) > -1) && (!y || r.dataset.year === y);
                        r.style.display = ok ? '' : 'none';
                        if (ok) r.querySelector('[data-no]').textContent = ++n;
                    });
                    cnt.textContent = n + ' data';
                    none.style.display = n ? 'none' : '';
                }
                q.addEventListener('input', run);
                if (yr) yr.addEventListener('change', run);
            });
        </script>
    @endpush
@endonce
