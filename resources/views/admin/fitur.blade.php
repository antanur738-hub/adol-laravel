@extends('admin.layout')
@section('title','Manajemen Fitur / Layanan')
@section('content')
<div class="g2">
  <div class="card">
    <div class="ch"><h3>Tambah Fitur Baru</h3></div>
    <form method="POST" action="{{ route('admin.fitur.store') }}">
      @csrf
      <div class="fgr">
        <div class="fg2 s2"><label>Nama Fitur *</label><input type="text" name="nama" required placeholder="Contoh: MPP Digital"></div>
        <div class="fg2 s2"><label>Deskripsi *</label><textarea name="deskripsi" rows="3" required placeholder="Deskripsi singkat fitur..."></textarea></div>
        <div class="fg2"><label>Icon (Font Awesome)</label><input type="text" name="icon" placeholder="fas fa-building-columns" value="fas fa-star"></div>
        <div class="fg2"><label>Warna Icon</label><input type="color" name="warna" value="#1565C0"></div>
        <div class="fg2 s2"><label>URL Instansi <small style="color:#94a3b8">(opsional — jika diisi, kartu bisa diklik langsung ke instansi)</small></label>
          <input type="url" name="url_instansi" placeholder="https://contoh-instansi.go.id"></div>
        <div class="fg2"><label>Urutan</label><input type="number" name="urutan" value="0"></div>
        <div class="fg2"><label>Status</label>
          <select name="status"><option value="1">Aktif</option><option value="0">Nonaktif</option></select></div>
      </div>
      <button type="submit" class="btn bp"><i class="fas fa-plus"></i> Tambah Fitur</button>
    </form>
  </div>
  <div class="card">
    <div class="ch"><h3>Daftar Fitur ({{ $fitur->count() }})</h3></div>
    <table>
      <thead><tr><th>Nama</th><th>Icon</th><th>URL Instansi</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($fitur as $f)
        <tr>
          <td>
            <strong>{{ $f->nama }}</strong>
            <div style="font-size:11px;color:#94a3b8;margin-top:2px;">{{ mb_substr($f->deskripsi,0,50) }}...</div>
          </td>
          <td><i class="{{ $f->icon }}" style="color:{{ $f->warna }};font-size:20px;"></i></td>
          <td>{{ $f->url_instansi ? '✓ '.mb_substr($f->url_instansi,0,30).'...' : '—' }}</td>
          <td>{{ $f->urutan }}</td>
          <td><span class="bge {{ $f->status ? 'bs' : 'bdc' }}">{{ $f->status ? 'Aktif' : 'Nonaktif' }}</span></td>
          <td>
            <button class="btn bo bsm" onclick="editFitur({{ json_encode($f) }})"><i class="fas fa-edit"></i></button>
            <form method="POST" action="{{ route('admin.fitur.destroy',$f->id) }}" style="display:inline" onsubmit="return confirm('Hapus fitur ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn bd bsm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada fitur.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:540px;margin:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h3 style="font-family:'Roboto Condensed',sans-serif;font-size:18px;font-weight:900;color:#0D47A1;">Edit Fitur</h3>
      <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">✕</button>
    </div>
    <form id="editForm" method="POST">
      @csrf @method('PUT')
      <div class="fgr">
        <div class="fg2 s2"><label>Nama Fitur *</label><input type="text" id="editNama" name="nama" required></div>
        <div class="fg2 s2"><label>Deskripsi *</label><textarea id="editDeskripsi" name="deskripsi" rows="3" required></textarea></div>
        <div class="fg2"><label>Icon</label><input type="text" id="editIcon" name="icon"></div>
        <div class="fg2"><label>Warna</label><input type="color" id="editWarna" name="warna"></div>
        <div class="fg2 s2"><label>URL Instansi</label><input type="url" id="editUrl" name="url_instansi"></div>
        <div class="fg2"><label>Urutan</label><input type="number" id="editUrutan" name="urutan"></div>
        <div class="fg2"><label>Status</label><select id="editStatus" name="status"><option value="1">Aktif</option><option value="0">Nonaktif</option></select></div>
      </div>
      <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan Perubahan</button>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function editFitur(f){
  document.getElementById('editModal').style.display='flex';
  document.getElementById('editForm').action='/admin/fitur/'+f.id;
  document.getElementById('editNama').value=f.nama;
  document.getElementById('editDeskripsi').value=f.deskripsi;
  document.getElementById('editIcon').value=f.icon;
  document.getElementById('editWarna').value=f.warna||'#1565C0';
  document.getElementById('editUrl').value=f.url_instansi||'';
  document.getElementById('editUrutan').value=f.urutan;
  document.getElementById('editStatus').value=f.status;
}
function closeModal(){document.getElementById('editModal').style.display='none';}
</script>
@endpush
