@extends('admin.layout')
@section('title','Dashboard')
@section('content')
<div class="sr">
  <div class="sc"><div class="sv">{{ $stats['fitur'] }}</div><div class="sl">Fitur Layanan</div></div>
  <div class="sc"><div class="sv">{{ $stats['instansi'] }}</div><div class="sl">Instansi Resmi</div></div>
  <div class="sc"><div class="sv">{{ $stats['faq'] }}</div><div class="sl">FAQ / Bantuan</div></div>
  <div class="sc"><div class="sv">{{ $stats['ulasan'] }}</div><div class="sl">Ulasan</div></div>
  <div class="sc"><div class="sv">{{ $stats['tentang'] }}</div><div class="sl">Tentang Kami</div></div>
  <div class="sc"><div class="sv" style="color:#DC2626">{{ $stats['kontak_baru'] }}</div><div class="sl">Pesan Baru</div></div>
</div>
<div class="g2">
  <div class="card">
    <div class="ch"><h3>Menu Cepat</h3></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
      <a href="{{ route('admin.fitur.index') }}" class="btn bo" style="justify-content:center"><i class="fas fa-th-large"></i> Kelola Fitur</a>
      <a href="{{ route('admin.instansi.index') }}" class="btn bo" style="justify-content:center"><i class="fas fa-building"></i> Instansi Resmi</a>
      <a href="{{ route('admin.tentang.index') }}" class="btn bo" style="justify-content:center"><i class="fas fa-info-circle"></i> Tentang Kami</a>
      <a href="{{ route('admin.faq.index') }}" class="btn bo" style="justify-content:center"><i class="fas fa-circle-question"></i> Kelola FAQ</a>
      <a href="{{ route('admin.ulasan.index') }}" class="btn bo" style="justify-content:center"><i class="fas fa-star"></i> Kelola Ulasan</a>
      <a href="{{ route('admin.settings.index') }}" class="btn bo" style="justify-content:center"><i class="fas fa-image"></i> Background/Settings</a>
    </div>
  </div>
  <div class="card">
    <div class="ch"><h3>Pesan Masuk Terbaru</h3><a href="{{ route('admin.kontak.index') }}" class="btn bo bsm">Lihat Semua</a></div>
    <table>
      <thead><tr><th>Nama</th><th>Subjek</th><th>Tanggal</th><th>Status</th></tr></thead>
      <tbody>
        @forelse($recentKontak as $k)
        <tr>
          <td>{{ $k->nama }}</td>
          <td>{{ $k->subjek ?: '—' }}</td>
          <td>{{ \Carbon\Carbon::parse($k->created_at)->format('d M Y') }}</td>
          <td><span class="bge {{ $k->status === 'baru' ? 'bdc' : 'bs' }}">{{ $k->status }}</span></td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada pesan masuk.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
