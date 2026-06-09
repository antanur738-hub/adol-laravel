@extends('admin.layout')
@section('title','Dashboard')
@section('content')

@php
$cards = [
    ['label'=>'Fitur Layanan', 'val'=>$stats['fitur'],      'icon'=>'fas fa-th-large',       'color'=>'blue'],
    ['label'=>'FAQ',           'val'=>$stats['faq'],        'icon'=>'fas fa-circle-question', 'color'=>'cyan'],
    ['label'=>'Ulasan',        'val'=>$stats['ulasan'],     'icon'=>'fas fa-star',            'color'=>'amber'],
    ['label'=>'Tentang',       'val'=>$stats['tentang'],    'icon'=>'fas fa-circle-info',     'color'=>'purple'],
    ['label'=>'Instansi',      'val'=>$stats['instansi'],   'icon'=>'fas fa-building',        'color'=>'green'],
    ['label'=>'Pesan Baru',    'val'=>$stats['kontak_baru'],'icon'=>'fas fa-envelope',        'color'=>'red'],
];
@endphp

<style>
.stat-icon-blue   { background:#DBEAFE; color:#1565C0; }
.stat-icon-cyan   { background:#CFFAFE; color:#0E7490; }
.stat-icon-amber  { background:#FEF3C7; color:#D97706; }
.stat-icon-purple { background:#EDE9FE; color:#7C3AED; }
.stat-icon-green  { background:#D1FAE5; color:#059669; }
.stat-icon-red    { background:#FEE2E2; color:#E53935; }
</style>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
    @foreach($cards as $c)
    <div class="card" style="margin-bottom:0;display:flex;align-items:center;gap:16px;">
        <div class="stat-icon-{{ $c['color'] }}"
             style="width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
            <i class="{{ $c['icon'] }}"></i>
        </div>
        <div>
            <div style="font-size:28px;font-weight:800;color:#0F172A;line-height:1;">{{ $c['val'] }}</div>
            <div style="font-size:13px;color:#64748B;margin-top:2px;">{{ $c['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-envelope" style="color:#1565C0"></i> Pesan Masuk Terbaru</h3>
        <a href="{{ route('admin.kontak.index') }}" class="btn bo" style="font-size:12px;padding:7px 14px;">Lihat Semua</a>
    </div>
    @if($recentKontak->isEmpty())
        <p style="color:#94a3b8;font-size:13px;">Belum ada pesan masuk.</p>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Subjek</th>
                    <th>Waktu</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @foreach($recentKontak as $k)
            <tr>
                <td>
                    <strong>{{ $k->nama }}</strong><br>
                    <span style="font-size:12px;color:#94a3b8;">{{ $k->email }}</span>
                </td>
                <td>{{ $k->subjek ?? '-' }}</td>
                <td style="font-size:12px;color:#64748B;">
                    {{ \Carbon\Carbon::parse($k->created_at)->diffForHumans() }}
                </td>
                <td>
                    @if($k->status == 'baru')
                        <span style="background:#FEF2F2;color:#E53935;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                            Baru
                        </span>
                    @else
                        <span style="background:#F0FDF4;color:#15803D;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                            {{ ucfirst($k->status) }}
                        </span>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection