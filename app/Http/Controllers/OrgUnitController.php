<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\OrgUnit;
use Illuminate\View\View;

/**
 * Ringkasan aset yang dipegang tiap Divisi dan Bidang (struktur dari HaloDek), dihitung per regu yang boleh dilihat.
 * Hanya-baca: struktur diubah di HaloDek (Struktur Organisasi).
 */
class OrgUnitController extends Controller
{
    public function index(): View
    {
        $units = $this->managedUnits();

        // [org_id][unit_id] => jumlah aset aktif yang dipegang langsung oleh bidang/divisi tsb
        $counts = Asset::query()->active()->whereNull('holder_id')->whereNotNull('holder_org_id')
            ->whereIn('unit_id', $units->pluck('id')->all() ?: [0])
            ->selectRaw('holder_org_id, unit_id, count(*) as c')->groupBy('holder_org_id', 'unit_id')->get()
            ->groupBy('holder_org_id')->map(fn ($rows) => $rows->pluck('c', 'unit_id')->map(fn ($c) => (int) $c));

        // Aktif, ditambah yang sudah nonaktif tapi masih memegang aset (perlu dialihkan).
        $all = OrgUnit::ordered()->get()->filter(fn ($o) => $o->is_active || $counts->has($o->id));

        return view('org.index', [
            'units' => $units,
            'counts' => $counts,
            'divisions' => $all->where('type', OrgUnit::DIVISI)->values(),
            'byDivision' => $all->where('type', OrgUnit::BIDANG)->toBase()->groupBy(fn ($d) => (int) $d->parent_id),
            'total' => $counts->flatten()->sum(),
        ]);
    }
}
