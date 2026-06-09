@extends('admin.layout')
@section('title','Halaman Bantuan (Preview)')
@section('content')
<div class="card">
  <div class="ch">
    <h3>Preview Halaman Bantuan</h3>
    <a href="{{ route('admin.faq.index') }}" class="btn bp bsm"><i class="fas fa-edit"></i> Kelola FAQ</a>
  </div>
  <p style="font-size:13px;color:#64748B;margin-bottom:20px;">Halaman Bantuan menampilkan FAQ yang aktif. Kelola konten FAQ melalui menu <strong>FAQ</strong> di sidebar.</p>
  @if($faq->count() === 0)
  <div style="text-align:center;padding:40px;color:#94a3b8;">
    <i class="fas fa-circle-question" style="font-size:40px;margin-bottom:12px;display:block;"></i>
    <p>Belum ada FAQ. <a href="{{ route('admin.faq.index') }}" style="color:#1565C0;font-weight:700;">Tambahkan FAQ</a> untuk halaman bantuan.</p>
  </div>
  @else
  <div style="max-width:700px;">
    @foreach($faq->groupBy('kategori') as $kat => $items)
    <div style="margin-bottom:24px;">
      <h4 style="font-size:13px;font-weight:700;color:#1565C0;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;padding-bottom:6px;border-bottom:2px solid #DBEAFE;">{{ $kat }}</h4>
      @foreach($items as $f)
      <div style="background:#F8FAFF;border:1px solid #DBEAFE;border-radius:10px;padding:14px 16px;margin-bottom:8px;">
        <div style="font-weight:700;font-size:14px;color:#0D47A1;margin-bottom:6px;">{{ $f->pertanyaan }}</div>
        <div style="font-size:13px;color:#475569;line-height:1.6;">{{ $f->jawaban }}</div>
      </div>
      @endforeach
    </div>
    @endforeach
  </div>
  @endif
</div>
@endsection
