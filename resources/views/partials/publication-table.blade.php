{{-- Tabel Kinerja & Publikasi (DataTables). Param: $type, $title (opsional) --}}
@php
    use App\Models\Publication;
    $items = Publication::active()->where('type', $type)->ordered()->get();
    $cfg = Publication::TYPES[$type];
    $has = fn ($f) => in_array($f, $cfg['fields'], true);
    $years = $items->pluck('year')->filter()->unique()->sortDesc()->values();
    $summary = Publication::summary($type, $items);
    $uid = 'pub-' . $type . '-' . substr(md5(uniqid()), 0, 5);
    $heading = $title ?: $cfg['label'];
    $icon = ['penelitian' => 'flask', 'pengabdian' => 'users', 'kerjasama' => 'briefcase', 'jurnal' => 'file-text-o', 'buku' => 'book', 'hki' => 'certificate'][$type] ?? 'table';
@endphp
<div class="pub-block" id="{{ $uid }}">
    <div class="pub-head">
        <div class="pub-title">
            <span class="pub-ic"><i class="fa fa-{{ $icon }}"></i></span>
            <div>
                <h3>{{ $heading }}</h3>
                <small>Diperbarui {{ optional($items->max('updated_at'))->translatedFormat('d F Y') ?? '—' }}</small>
            </div>
        </div>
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
        <table class="pub-table table display nowrap" style="width:100%" data-pub-table data-title="{{ $heading }}">
            <thead>
                <tr>
                    <th class="c-no" data-orderable="false">No</th>
                    <th data-priority="1">{{ $type === 'kerjasama' ? 'Mitra / Kerjasama' : 'Judul' }}</th>
                    @if($has('authors'))<th data-priority="4">{{ Publication::fieldLabel($type, 'authors') }}</th>@endif
                    @if($has('activity'))<th>Bentuk Kegiatan</th>@endif
                    @if($has('field'))<th>Bidang</th>@endif
                    @if($has('level'))<th>Tingkat</th>@endif
                    @if($has('funding_source'))<th>Pendanaan</th>@endif
                    @if($has('students'))<th>Mahasiswa Terlibat</th>@endif
                    @if($has('citations'))<th class="c-num" data-priority="3">Sitasi</th>@endif
                    @if($years->isNotEmpty())<th class="c-num c-year" data-priority="5">Tahun</th>@endif
                    <th class="c-link" data-orderable="false" data-priority="2">Bukti</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $p)
                    <tr>
                        <td class="c-no">{{ $i + 1 }}</td>
                        <td class="c-title">
                            {{ $p->title }}
                            @if($p->benefit)<div class="pub-sub"><b>Manfaat:</b> {{ $p->benefit }}</div>@endif
                        </td>
                        @if($has('authors'))
                            @php $ppl = $p->listOf('authors'); @endphp
                            <td class="c-wrap">
                                @if(count($ppl) > 1 && in_array($type, ['penelitian', 'pengabdian']))
                                    <ul class="pub-list">@foreach($ppl as $nm)<li>{{ $nm }}</li>@endforeach</ul>
                                @else{{ implode(', ', $ppl) ?: '—' }}@endif
                            </td>
                        @endif
                        @if($has('activity'))<td class="c-wrap">{{ $p->activity ?: '—' }}</td>@endif
                        @if($has('field'))<td class="c-wrap">{{ $p->field ?: '—' }}</td>@endif
                        @if($has('level'))<td>@if($p->level)<span class="pub-badge">{{ $p->level }}</span>@else—@endif</td>@endif
                        @if($has('funding_source'))
                            <td data-order="{{ (int) $p->funding_amount }}">
                                @if($p->funding_source)<span class="pub-badge">{{ $p->funding_source }}</span>@endif
                                @if($p->rupiah)<div class="pub-money">{{ $p->rupiah }}</div>@endif
                                @if(!$p->funding_source && !$p->rupiah)—@endif
                            </td>
                        @endif
                        @if($has('students'))
                            @php $st = $p->listOf('students'); @endphp
                            <td class="c-wrap" data-order="{{ count($st) }}">
                                @if($st)<ul class="pub-list">@foreach($st as $nm)<li>{{ $nm }}</li>@endforeach</ul>@else<span class="pub-muted">—</span>@endif
                            </td>
                        @endif
                        @if($has('citations'))<td class="c-num" data-order="{{ (int) $p->citations }}"><b>{{ $p->citations ?? '—' }}</b></td>@endif
                        @if($years->isNotEmpty())<td class="c-num">{{ $p->year ?: '—' }}</td>@endif
                        <td class="c-link">
                            @if($p->link)<a href="{{ $p->link }}" target="_blank" rel="noopener" class="pub-btn" title="Buka bukti"><i class="fa fa-external-link"></i> Lihat</a>@else<span class="pub-muted">—</span>@endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($years->count() > 1)
            <select class="pub-year" aria-label="Filter tahun" data-pub-year hidden>
                <option value="">Semua tahun</option>
                @foreach($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
            </select>
        @endif
    @endif
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('lte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('lte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('lte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
        <style>
            .pub-block{--pt-ink:#0f172a;--pt-ink2:#334155;--pt-muted:#64748b;--pt-line:#e2e8f0;--pt-soft:#f8fafc;--pt-accent:#1e3a5f;
                background:#fff;border:1px solid var(--pt-line);border-radius:12px;padding:24px;margin-bottom:8px;font-size:14px;color:var(--pt-ink2)}
            .pub-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;padding-bottom:18px;margin-bottom:18px;border-bottom:1px solid var(--pt-line)}
            .pub-title{display:flex;align-items:center;gap:12px}
            .pub-title h3{font-size:20px;margin:0;color:var(--pt-ink);text-transform:none;letter-spacing:0}
            .pub-title small{color:var(--pt-muted);font-size:12.5px}
            .pub-ic{width:42px;height:42px;border-radius:10px;display:grid;place-items:center;background:var(--pt-soft);border:1px solid var(--pt-line);color:var(--pt-accent);font-size:18px}
            .pub-stats{display:flex;flex-wrap:wrap;border:1px solid var(--pt-line);border-radius:10px;overflow:hidden}
            .pub-stat{padding:8px 18px;min-width:110px;line-height:1.25;border-left:1px solid var(--pt-line)}
            .pub-stat:first-child{border-left:0}
            .pub-stat b{display:block;font-size:19px;color:var(--pt-ink);font-weight:700}
            .pub-stat span{font-size:12px;color:var(--pt-muted)}
            /* toolbar DataTables */
            .pub-block .dt-top{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:12px}
            .pub-block .dt-top .dataTables_filter{margin-left:auto}
            .pub-block .dataTables_length label,.pub-block .dataTables_filter label{margin:0;color:var(--pt-muted);font-size:13px;display:flex;align-items:center;gap:8px}
            .pub-block .dataTables_filter input,.pub-block .dataTables_length select,.pub-block .pub-year{height:38px;border:1px solid var(--pt-line);border-radius:8px;font-size:13.5px;color:var(--pt-ink2);background:#fff;margin:0!important}
            .pub-block .dataTables_filter input{width:260px;padding:0 12px}
            .pub-block .dataTables_length select{padding:0 26px 0 10px;width:auto}
            .pub-block .pub-year{padding:0 10px}
            .pub-block .dataTables_filter input:focus,.pub-block select:focus{outline:none;border-color:var(--pt-accent);box-shadow:0 0 0 3px rgba(30,58,95,.12)}
            .pub-block .dt-buttons{display:inline-flex;gap:6px}
            .pub-block .dt-buttons .btn{background:#fff;border:1px solid var(--pt-line)!important;color:var(--pt-ink2);font-size:13px;font-weight:600;border-radius:8px!important;padding:7px 12px;box-shadow:none}
            .pub-block .dt-buttons .btn:hover{background:var(--pt-soft);color:var(--pt-ink)}
            /* tabel */
            .pub-block table.pub-table{border-collapse:collapse!important;margin:0!important;border-top:1px solid var(--pt-line)}
            .pub-block table.pub-table thead th{background:var(--pt-soft);color:var(--pt-ink);font-weight:700;font-size:12.5px;text-transform:uppercase;letter-spacing:.03em;border-bottom:1px solid var(--pt-line)!important;border-top:0;padding:12px 28px 12px 12px;vertical-align:middle}
            .pub-block table.pub-table thead th.c-no{padding-right:12px}
            .pub-block table.pub-table td{padding:13px 12px;border-top:0;border-bottom:1px solid #eef2f6;vertical-align:top;line-height:1.55}
            .pub-block table.pub-table tbody tr:hover td{background:#f8fafc}
            .pub-block table.pub-table .c-title,.pub-block table.pub-table .c-wrap{white-space:normal}
            .pub-block table.pub-table .c-title{font-weight:600;color:var(--pt-ink);min-width:280px;max-width:520px}
            .pub-block table.pub-table .c-wrap{min-width:170px;max-width:320px}
            .pub-block .c-no{width:44px;color:var(--pt-muted);text-align:center}
            .pub-block .c-num{text-align:center}
            .pub-sub{font-weight:400;color:var(--pt-muted);font-size:13px;margin-top:6px}
            .pub-list{margin:0;padding-left:16px}
            .pub-list li{margin:0 0 2px;list-style:disc}
            .pub-badge{display:inline-block;background:#f1f5f9;color:var(--pt-ink2);border:1px solid var(--pt-line);border-radius:6px;padding:1px 8px;font-size:12px;font-weight:600}
            .pub-money{font-weight:600;margin-top:4px;color:var(--pt-ink)}
            .pub-muted{color:#cbd5e1}
            .pub-btn{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--pt-line);background:#fff;color:var(--pt-accent);border-radius:7px;padding:5px 11px;font-size:13px;font-weight:600}
            .pub-btn:hover{background:var(--pt-accent);border-color:var(--pt-accent);color:#fff;text-decoration:none}
            /* bawah */
            .pub-block .dt-bottom{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-top:14px}
            .pub-block .dataTables_info{padding:0!important;color:var(--pt-muted);font-size:13px}
            .pub-block .pagination{margin:0!important;gap:4px}
            .pub-block .page-link{border:1px solid var(--pt-line);border-radius:7px!important;color:var(--pt-ink2);font-size:13px;padding:6px 11px;min-width:34px;text-align:center}
            .pub-block .page-item.active .page-link{background:var(--pt-ink);border-color:var(--pt-ink);color:#fff}
            .pub-block .page-item.disabled .page-link{color:#cbd5e1}
            .pub-block .page-link:focus{box-shadow:0 0 0 3px rgba(30,58,95,.15)}
            .pub-block table.dataTable>tbody>tr.child ul.dtr-details{width:100%}
            .pub-block table.dataTable>tbody>tr.child span.dtr-title{color:var(--pt-muted);font-size:12px;min-width:110px}
            .pub-block table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control:before{background:var(--pt-accent);box-shadow:none;border:0;top:16px}
            .pub-empty{text-align:center;color:#94a3b8;padding:30px 10px}
            @media (max-width:767px){
                .pub-block{padding:16px}
                .pub-block .dt-top .dataTables_filter{margin-left:0;width:100%}
                .pub-block .dataTables_filter input{width:100%!important}
                .pub-block .dt-top .dataTables_length{flex:1}
                .pub-block .dataTables_filter label{width:100%}
                .pub-block table.pub-table .c-title{min-width:0}
                .pub-stats{width:100%}
                .pub-stat{flex:1}
            }
        </style>
    @endpush
    @push('scripts')
        <script src="{{ asset('lte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/jszip/jszip.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('lte/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
        <script>
            $(function () {
                var exportBody = function (data, row, col, node) {
                    var a = $(node).find('a[href]');
                    if (a.length) return a.attr('href');
                    return String(data).replace(/<\/li>\s*<li>/g, '; ').replace(/<br\s*\/?>/g, ' ').replace(/<[^>]+>/g, '')
                        .replace(/&amp;/g, '&').replace(/\s+/g, ' ').trim();
                };
                $('[data-pub-table]').each(function () {
                    var $t = $(this), $box = $t.closest('.pub-block'), title = $t.data('title');
                    var yearIdx = $t.find('thead th.c-year').index();
                    var opts = { columns: ':not(.c-no)', format: { body: exportBody } };
                    var dt = $t.DataTable({
                        responsive: true,
                        autoWidth: false,
                        order: [],
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
                        dom: '<"dt-top"Bl<"dt-year">f>t<"dt-bottom"ip>',
                        buttons: [
                            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> Excel', title: title, exportOptions: opts },
                            { extend: 'csvHtml5', text: '<i class="fa fa-file-text-o"></i> CSV', title: title, exportOptions: opts },
                            { extend: 'print', text: '<i class="fa fa-print"></i> Cetak', title: title, exportOptions: { columns: ':not(.c-no):not(.c-link)', stripHtml: true } }
                        ],
                        columnDefs: [{ targets: 0, searchable: false }],
                        language: {
                            search: '', searchPlaceholder: 'Cari judul, nama, atau kata kunci…',
                            lengthMenu: 'Tampilkan _MENU_',
                            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                            infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_ data)',
                            zeroRecords: 'Tidak ada data yang cocok', emptyTable: 'Belum ada data',
                            paginate: { first: '«', last: '»', next: '›', previous: '‹' }
                        }
                    });
                    // Nomor urut selalu 1..n sesuai urutan, pencarian & halaman
                    dt.on('draw.dt', function () {
                        var i = dt.page.info().start;
                        dt.column(0, { search: 'applied', order: 'applied', page: 'current' }).nodes().each(function (cell) { cell.innerHTML = ++i; });
                    }).draw(false);
                    // Filter tahun
                    var $y = $box.find('[data-pub-year]');
                    if ($y.length && yearIdx > -1) {
                        $box.find('.dt-year').append($y.prop('hidden', false));
                        $y.on('change', function () { dt.column(yearIdx).search(this.value ? '^' + this.value + '$' : '', true, false).draw(); });
                    }
                });
            });
        </script>
    @endpush
@endonce
