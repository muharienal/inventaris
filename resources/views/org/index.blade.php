@extends('layouts.app')
@section('title', 'Bidang & Divisi')
@section('subtitle', 'Aset yang dipegang bersama oleh satu bidang atau divisi. Struktur mengikuti HaloDek.')

@section('content')
@php
    // Satu baris: nama + jumlah aset per regu (tiap angka membuka daftar aset terfilter).
    $row = function ($o, bool $child) use ($counts, $units) {
        $per = $counts->get($o->id, collect());
        return compact('o', 'child', 'per') + ['sum' => $per->sum()];
    };
    $rows = collect();
    foreach ($divisions as $d) {
        $rows->push($row($d, false));
        foreach ($byDivision->get($d->id, collect()) as $b) { $rows->push($row($b, true)); }
    }
    $orphans = $byDivision->except($divisions->pluck('id')->all())->flatten();
    foreach ($orphans as $b) { $rows->push($row($b, false)); }
@endphp

<div class="card">
    <div class="card-head">
        <h2>Aset per Bidang &amp; Divisi</h2>
        <span class="muted text-sm">{{ $total }} aset dipegang bidang/divisi</span>
    </div>
    @if ($rows->isEmpty())
        <x-empty icon="building" title="Belum ada bidang atau divisi">Struktur diambil dari HaloDek bersama data pegawai. Superadmin bisa menekan <strong>Ambil sekarang</strong> di menu Pengguna.</x-empty>
    @else
        <div class="table-wrap"><table class="table org-table">
            <thead><tr><th>Bidang / Divisi</th><th>Aset dipegang</th><th>Per regu</th></tr></thead>
            <tbody>@foreach ($rows as $r)
                <tr class="{{ $r['child'] ? 'org-child' : 'org-parent' }}">
                    <td>
                        <span class="{{ $r['child'] ? '' : 'strong' }}">{{ $r['o']->label() }}</span>
                        @unless ($r['o']->is_active)<span class="badge tone-red plain" style="margin-left:6px">Nonaktif di HaloDek</span>@endunless
                    </td>
                    <td class="strong">{{ $r['sum'] ?: '-' }}</td>
                    <td>
                        @if ($r['sum'])
                            <div class="flex gap-2 wrap">@foreach ($units as $u)@if ($r['per']->get($u->id))
                                <a class="chip-link" href="{{ route('assets.index', ['unit' => $u->id, 'org' => $r['o']->id]) }}">{{ $u->name }} <b>{{ $r['per']->get($u->id) }}</b></a>
                            @endif @endforeach</div>
                        @else
                            <span class="muted">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach</tbody>
        </table></div>
    @endif
</div>
<p class="hint mt-3">Aset yang dipegang perorangan tidak dihitung di sini. Aset milik bidang/divisi yang sudah nonaktif juga muncul di <strong>Perlu perhatian</strong> agar dialihkan.</p>
@endsection
