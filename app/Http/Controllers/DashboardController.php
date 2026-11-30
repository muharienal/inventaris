<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\AssetReport;
use App\Models\Consumable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return $this->admin($user);
    }

    private function admin(User $user): View
    {
        $unitIds = $user->unitIds() ?: [0];
        $assets = fn () => Asset::query()->whereIn('unit_id', $unitIds);
        $days = config('inventaris.due_soon_days');

        $byStatus = $assets()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $stats = [
            'total' => $byStatus->except('nonaktif')->sum(),
            'dipinjam' => (int) ($byStatus['dipinjam'] ?? 0),
            'servis' => $assets()->serviceDue($days)->count(),
            'menipis' => Consumable::whereIn('unit_id', $unitIds)->low()->count(),
        ];

        // "Perlu perhatian": dikelompokkan per jenis; tiap kelompok beberapa baris + jumlah total + tautan "Lihat semua".
        $show = 4;
        $overdue = fn () => AssetMovement::where('type', 'pinjam')->whereNull('returned_at')->whereDate('due_back_at', '<', today())
            ->whereHas('asset', fn ($q) => $q->whereIn('unit_id', $unitIds));
        $openReports = fn () => Asset::query()->whereIn('unit_id', $unitIds)->whereHas('reports', fn ($r) => $r->whereIn('status', ['menunggu', 'diproses']));
        // Regu pertama yang punya isi di kelompok itu (daftar aset dibuka per regu; tab regu menjaga filternya).
        $firstUnit = fn ($q) => (clone $q)->reorder()->value('unit_id') ?? ($unitIds[0] ?? null);
        $attentionCount = [
            'overdueLoans' => $overdue()->count(),
            'reports' => $openReports()->count(),
            'inactiveHolders' => $assets()->inactiveHolder()->count(),
            'service' => $stats['servis'],
            'expiring' => $assets()->dueSoon($days)->count(),
            'lowStock' => $stats['menipis'],
        ];
        $attentionLink = [
            'overdueLoans' => route('assets.index', ['unit' => $firstUnit(Asset::query()->whereIn('id', $overdue()->select('asset_id'))), 'perhatian' => 'terlambat']),
            'reports' => route('assets.index', ['unit' => $firstUnit($openReports()), 'perhatian' => 'laporan']),
            'inactiveHolders' => route('assets.index', ['unit' => $firstUnit($assets()->inactiveHolder()), 'perhatian' => 'pemegang']),
            'service' => route('assets.index', ['unit' => $firstUnit($assets()->serviceDue($days)), 'perhatian' => 'servis']),
            'expiring' => route('assets.index', ['unit' => $firstUnit($assets()->dueSoon($days)), 'perhatian' => 'garansi']),
            'lowStock' => route('consumables.index', ['unit' => $firstUnit(Consumable::whereIn('unit_id', $unitIds)->low()), 'filter' => 'menipis']),
        ];
        $attention = [
            'overdueLoans' => AssetMovement::with(['asset', 'toHolder'])->where('type', 'pinjam')->whereNull('returned_at')
                ->whereDate('due_back_at', '<', today())->whereHas('asset', fn ($q) => $q->whereIn('unit_id', $unitIds))->orderBy('due_back_at')->take($show)->get(),
            // Pemegang sudah nonaktif (pegawai keluar, bidang/divisi dihapus di HaloDek) tetapi masih tercatat memegang aset.
            'inactiveHolders' => $assets()->inactiveHolder()->with(['holder', 'holderOrg'])->orderBy('code')->take($show)->get(),
            'service' => $assets()->serviceDue($days)->with('location')->orderBy('next_service_at')->take($show)->get(),
            'expiring' => $assets()->dueSoon($days)->with('location')->orderBy('due_date')->take($show)->get(),
            // "+ 0.0": stock & min_stock unsigned; selisih negatif membuat MySQL error tanpa ini.
            'lowStock' => Consumable::whereIn('unit_id', $unitIds)->low()->orderByRaw('(stock + 0.0) - min_stock')->take($show)->get(),
            // Satu baris per aset, walau laporannya lebih dari satu.
            'reports' => AssetReport::with('asset')->whereIn('status', ['menunggu', 'diproses'])->whereHas('asset', fn ($q) => $q->whereIn('unit_id', $unitIds))
                ->latest('reported_at')->take(200)->get()->groupBy('asset_id')->take($show),
        ];

        // Mutasi stok keluar terbaru (siapa menerima apa).
        $recentOut = \App\Models\StockMovement::with('consumable')->where('type', 'keluar')
            ->whereHas('consumable', fn ($q) => $q->whereIn('unit_id', $unitIds))->latest()->take(6)->get();

        $units = $this->managedUnits()->map(fn ($u) => [
            'unit' => $u,
            'assets' => Asset::where('unit_id', $u->id)->active()->count(),
            'stock' => Consumable::where('unit_id', $u->id)->where('is_active', true)->count(),
        ]);

        return view('dashboard.admin', compact('stats', 'byStatus', 'attention', 'attentionCount', 'attentionLink', 'recentOut', 'units'));
    }
}
