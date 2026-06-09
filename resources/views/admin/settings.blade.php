@extends('admin.layout')
@section('title','Settings & Background')
@section('content')

<!-- Background Upload -->
<div class="card" style="margin-bottom:20px;">
  <div class="ch"><h3><i class="fas fa-image" style="color:#1565C0"></i> Ganti Background Hero</h3></div>
  <p style="font-size:13px;color:#64748B;margin-bottom:16px;">Upload foto/gambar untuk background section hero di halaman utama. Format: JPG, PNG, WEBP. Maks: 5MB.</p>
  @php $bg = $settings->firstWhere('key_name','hero_background'); @endphp
  @if($bg && $bg->value)
  <div style="margin-bottom:16px;">
    <p style="font-size:12px;color:#64748B;margin-bottom:8px;"><strong>Background saat ini:</strong></p>
    <img src="{{ $bg->value }}" style="width:100%;max-width:400px;height:150px;object-fit:cover;border-radius:12px;border:2px solid #DBEAFE;" alt="Background Hero">
  </div>
  @endif
  <form method="POST" action="{{ route('admin.settings.background') }}" enctype="multipart/form-data">
    @csrf
    <div class="fg2">
      <label>Pilih Foto Background</label>
      <input type="file" name="background" accept="image/jpeg,image/png,image/webp" required>
      <small style="color:#94a3b8;font-size:11px;">Rekomendasi ukuran minimal 1920×1080px untuk tampilan terbaik.</small>
    </div>
    <button type="submit" class="btn bp"><i class="fas fa-upload"></i> Upload Background</button>
    @if($bg && $bg->value)
    <button type="button" class="btn bo" style="margin-left:10px;" onclick="hapusBg()" title="Hapus background, kembali ke warna biru"><i class="fas fa-times"></i> Hapus Background</button>
    @endif
  </form>
</div>

<!-- Settings Umum -->
<div class="card">
  <div class="ch"><h3>Pengaturan Umum</h3></div>
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <div style="display:grid;gap:10px;">
      @foreach($settings->groupBy('group_name') as $group => $items)
      <div style="margin-bottom:10px;">
        <div style="font-size:11px;font-weight:700;color:#1565C0;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;padding-bottom:6px;border-bottom:2px solid #DBEAFE;">{{ strtoupper($group) }}</div>
        <div class="fgr">
          @foreach($items as $s)
          @if($s->key_name !== 'hero_background')
          <div class="fg2">
            <label>{{ $s->label ?? $s->key_name }}</label>
            @if(strlen($s->value ?? '') > 80 || in_array($s->key_name, ['hero_title','tentang_desc']))
              <textarea name="setting[{{ $s->key_name }}]" rows="3">{{ $s->value }}</textarea>
            @else
              <input type="{{ str_contains($s->key_name,'url') || str_contains($s->key_name,'instagram') || str_contains($s->key_name,'facebook') || str_contains($s->key_name,'twitter') || str_contains($s->key_name,'youtube') ? 'url' : 'text' }}" name="setting[{{ $s->key_name }}]" value="{{ $s->value }}">
            @endif
          </div>
          @endif
          @endforeach
        </div>
      </div>
      @endforeach
    </div>
    <div style="margin-top:20px;">
      <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan Semua Pengaturan</button>
    </div>
  </form>
</div>

<!-- Form hapus background (hidden) -->
<form id="hapusBgForm" method="POST" action="{{ route('admin.settings.update') }}" style="display:none">
  @csrf
  <input type="hidden" name="setting[hero_background]" value="">
</form>
@endsection
@push('scripts')
<script>
function hapusBg(){
  if(confirm('Hapus background? Hero akan kembali ke warna biru.')){
    document.getElementById('hapusBgForm').submit();
  }
}
</script>
@endpush
