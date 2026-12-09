<?php

namespace App\Http\Controllers\Admin;

use App\Models\Publication;
use App\Support\PublicationImporter;
use App\Support\XlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kinerja & Publikasi: penelitian, pengabdian, kerjasama, jurnal, buku, HKI. */
class PublicationController extends AdminController
{
    private function type(Request $request): string
    {
        $t = $request->route('type') ?? $request->query('type');
        return array_key_exists($t, Publication::TYPES) ? $t : 'penelitian';
    }

    public function index(Request $request)
    {
        $type = $this->type($request);
        $items = Publication::where('type', $type)->ordered()->get();
        $counts = Publication::selectRaw('type, count(*) c')->groupBy('type')->pluck('c', 'type');
        $summary = Publication::summary($type, $items->where('is_active', true));

        return view('admin.publications.index', compact('type', 'items', 'counts', 'summary'));
    }

    public function create(Request $request)
    {
        $type = $this->type($request);
        return view('admin.publications.form', ['pub' => new Publication(['type' => $type, 'is_active' => true]), 'type' => $type]);
    }

    public function store(Request $request)
    {
        $type = $this->type($request);
        $pub = new Publication(['type' => $type, 'sort_order' => (int) Publication::where('type', $type)->max('sort_order') + 1]);
        $this->fill($pub, $request);
        $pub->save();

        return $this->done($request, Publication::typeLabel($type, true) . ' ditambahkan.', $this->after($request, $pub));
    }

    public function edit(Publication $publication)
    {
        return view('admin.publications.form', ['pub' => $publication, 'type' => $publication->type]);
    }

    public function update(Request $request, Publication $publication)
    {
        $this->fill($publication, $request);
        $publication->save();

        return $this->done($request, Publication::typeLabel($publication->type, true) . ' diperbarui.', $this->after($request, $publication));
    }

    public function destroy(Request $request, Publication $publication)
    {
        $publication->delete();
        return $this->done($request, 'Data dihapus.');
    }

    /** Ekspor satu jenis ke Excel (.xlsx), atau CSV bila ekstensi zip tidak tersedia di server. */
    public function export(Request $request)
    {
        $type = $this->type($request);
        $fields = Publication::TYPES[$type]['fields'];
        $head = array_merge(['No', Publication::TYPES[$type]['title']], array_map(fn ($f) => Publication::fieldLabel($type, $f), $fields), ['Status']);
        $rows = [$head];
        foreach (Publication::where('type', $type)->ordered()->get() as $i => $p) {
            $row = [$i + 1, $p->title];
            foreach ($fields as $f) {
                $row[] = $p->{$f};
            }
            $row[] = $p->is_active ? 'Tampil' : 'Disembunyikan';
            $rows[] = $row;
        }
        $name = 'data-' . $type . '-' . now()->format('Y-m-d');

        if (XlsxWriter::available()) {
            $path = tempnam(sys_get_temp_dir(), 'xlsx');
            XlsxWriter::write($path, Publication::typeLabel($type, true), $rows);
            return response()->download($path, $name . '.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend();
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($rows as $r) {
                fputcsv($out, $r, ';');
            }
            fclose($out);
        }, $name . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Ambil ulang data dari Google Sheets lama. */
    public function import(Request $request, PublicationImporter $importer)
    {
        $type = $this->type($request);
        $mode = $request->validate(['mode' => ['required', Rule::in(['replace', 'append'])]])['mode'];

        try {
            $n = $importer->run([$type], $mode === 'replace')[$type];
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal mengambil data dari Google Sheets. Pastikan sheet masih dipublikasikan ke web dan server terhubung ke internet.'], 422);
        }

        return $this->done($request, "$n data " . strtolower(Publication::typeLabel($type, true)) . ' diimpor dari Google Sheets.', route('admin.publications.index', ['type' => $type]));
    }

    private function fill(Publication $p, Request $request): void
    {
        $type = $p->type;
        $rules = [
            'title' => ['required', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
            'authors' => ['nullable', 'string', 'max:5000'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 2)],
            'funding_source' => ['nullable', 'string', 'max:255'],
            'funding_amount' => ['nullable', 'string', 'max:30'],
            'students' => ['nullable', 'string', 'max:5000'],
            'activity' => ['nullable', 'string', 'max:2000'],
            'field' => ['nullable', 'string', 'max:255'],
            'level' => ['nullable', 'string', 'max:30'],
            'benefit' => ['nullable', 'string', 'max:3000'],
            'citations' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'link' => ['nullable', 'url', 'max:2048'],
        ];
        $data = $request->validate($rules, [], [
            'title' => Publication::TYPES[$type]['title'],
            'authors' => Publication::fieldLabel($type, 'authors'),
            'year' => 'tahun', 'funding_amount' => 'jumlah dana', 'citations' => 'jumlah sitasi', 'link' => 'link bukti',
        ]);

        $p->title = trim(preg_replace('/\s+/', ' ', $data['title']));
        $p->is_active = (bool) $data['is_active'];
        foreach (Publication::TYPES[$type]['fields'] as $f) {
            $v = $data[$f] ?? null;
            if ($f === 'funding_amount') {
                $v = ($d = preg_replace('/\D/', '', preg_replace('/,\d{1,2}$/', '', (string) $v))) === '' ? null : (int) $d;
            } elseif (in_array($f, ['authors', 'students'], true)) {
                $v = implode("\n", array_filter(array_map('trim', preg_split('/\R/', (string) $v)))) ?: null;
            }
            $p->{$f} = $v;
        }
    }

    private function after(Request $request, Publication $p): string
    {
        return match ($request->input('_after')) {
            'new' => route('admin.publications.create', ['type' => $p->type]),
            'stay' => route('admin.publications.edit', $p),
            default => route('admin.publications.index', ['type' => $p->type]),
        };
    }
}
