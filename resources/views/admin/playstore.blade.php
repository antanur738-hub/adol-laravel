@extends('admin.layout')
@section('title','Data Play Store')
@section('content')
<div class="card">
  <div class="ch"><h3>Update Data Play Store</h3></div>
  <p style="font-size:13px;color:#64748B;margin-bottom:20px;"><i class="fas fa-info-circle" style="color:#1565C0"></i> Data ini ditampilkan di Hero dan Section Tentang Kami. Isi secara manual dari Google Play Console.</p>
  <form method="POST" action="{{ route('admin.playstore.update') }}">
    @csrf
    <div style="display:grid;gap:16px;">
      @foreach($psInfo as $ps)
      <div style="background:#F8FAFF;border:1px solid #DBEAFE;border-radius:12px;padding:18px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
          <div style="font-weight:700;font-size:14px;color:#0D47A1;">{{ $ps->metric_label }}</div>
          <span class="bge bi" style="font-size:10px;">{{ $ps->metric_key }}</span>
        </div>
        <div class="fgr">
          <div class="fg2"><label>Nilai Ditampilkan</label>
            <input type="text" name="ps[{{ $ps->metric_key }}]" value="{{ $ps->metric_value }}" placeholder="Contoh: 250.000+">
          </div>
          <div class="fg2"><label>Per Tanggal</label>
            <input type="date" name="pst[{{ $ps->metric_key }}]" value="{{ $ps->per_tanggal }}">
          </div>
        </div>
        @if($ps->sumber)
        <div style="font-size:11px;color:#94a3b8;margin-top:4px;"><i class="fas fa-link"></i> Sumber: {{ $ps->sumber }}</div>
        @endif
      </div>
      @endforeach
    </div>
    <div style="margin-top:20px;">
      <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan Data Play Store</button>
    </div>
  </form>
</div>
@endsection
