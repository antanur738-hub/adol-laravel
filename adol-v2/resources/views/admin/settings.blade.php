@extends('admin.layout')
@section('title','Pengaturan')
@section('content')

{{-- BACKGROUND HERO --}}
<div class="card" style="margin-bottom:20px;">
  <div class="ch"><h3><i class="fas fa-image" style="color:#1565C0"></i> Background Hero</h3></div>
  <p style="font-size:13px;color:#64748B;margin-bottom:16px;">Upload gambar untuk background section hero di halaman utama. Format: JPG, PNG, WEBP. Maks 5MB. Rekomendasi: 1920×1080px.</p>
  @php $bg = $settings->firstWhere('key_name','hero_background'); @endphp
  @if($bg && $bg->value)
  <div style="margin-bottom:16px;">
    <p style="font-size:12px;color:#64748B;margin-bottom:8px;font-weight:600;">Background aktif:</p>
    <img src="{{ $bg->value }}" style="width:100%;max-width:480px;height:180px;object-fit:cover;border-radius:12px;border:2px solid #DBEAFE;">
  </div>
  @endif
  <form method="POST" action="{{ route('admin.settings.background') }}" enctype="multipart/form-data">
    @csrf
    <div class="fg2" style="max-width:400px;">
      <label>Pilih Foto Background</label>
      <input type="file" name="background" accept="image/jpeg,image/png,image/webp" required>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
      <button type="submit" class="btn bp"><i class="fas fa-upload"></i> Upload Background</button>
      @if($bg && $bg->value)
      <form method="POST" action="{{ route('admin.settings.background.delete') }}" onsubmit="return confirm('Hapus background? Hero akan kembali ke warna biru.')">
        @csrf @method('DELETE')
        <button type="submit" class="btn bd"><i class="fas fa-times"></i> Hapus Background</button>
      </form>
      @endif
    </div>
  </form>
</div>

{{-- SETTINGS UMUM --}}
<div class="card">
  <div class="ch"><h3><i class="fas fa-gear" style="color:#1565C0"></i> Pengaturan Umum</h3></div>
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @foreach($settings->groupBy('group_name') as $group => $items)
    <div style="margin-bottom:18px;">
      <div style="font-size:11px;font-weight:700;color:#1565C0;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;padding-bottom:6px;border-bottom:2px solid #DBEAFE;">{{ strtoupper($group) }}</div>
      <div class="fgr">
        @foreach($items as $s)
        @if($s->key_name !== 'hero_background')
        <div class="fg2">
          <label>{{ $s->label ?? $s->key_name }}</label>
          @if(strlen($s->value??'') > 80 || in_array($s->key_name,['tentang_desc']))
            <textarea name="setting[{{ $s->key_name }}]" rows="3">{{ $s->value }}</textarea>
          @else
            <input type="text" name="setting[{{ $s->key_name }}]" value="{{ $s->value }}">
          @endif
        </div>
        @endif
        @endforeach
      </div>
    </div>
    @endforeach
    <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan Semua Pengaturan</button>
  </form>
</div>
@endsection