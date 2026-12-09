<?php

namespace App\Http\Controllers\Admin;

use App\Support\AdminRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Aksi cepat lintas modul: ubah status tayang dan urutan (drag & drop). */
class ContentActionController extends AdminController
{
    public function toggle(Request $request, string $module, int $id)
    {
        $cfg = AdminRegistry::MODULES[$module] ?? abort(404);
        $record = $cfg['model']::findOrFail($id);
        $field = $cfg['active'];
        $record->{$field} = !$record->{$field};
        if ($module === 'blog' && $record->{$field} && !$record->published_at) {
            $record->published_at = now();
        }
        $record->save();
        AdminRegistry::flushFrontendCache();

        return response()->json([
            'active' => (bool) $record->{$field},
            'message' => $record->{$field} ? 'Ditampilkan di website.' : 'Disembunyikan dari website.',
        ]);
    }

    public function reorder(Request $request, string $module)
    {
        $cfg = AdminRegistry::MODULES[$module] ?? abort(404);
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];

        DB::transaction(function () use ($cfg, $ids) {
            foreach (array_values($ids) as $i => $id) {
                $cfg['model']::whereKey($id)->update(['sort_order' => $i + 1]);
            }
        });
        AdminRegistry::flushFrontendCache();

        return response()->json(['message' => 'Urutan tersimpan.']);
    }
}
