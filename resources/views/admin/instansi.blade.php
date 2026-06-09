@extends('admin.layout')
@section('title','Manajemen Instansi Resmi')
@section('content')
<div class="g2">
  <div class="card">
    <div class="ch"><h3>Tambah Instansi Baru</h3></div>
    <form method="POST" action="{{ route('admin.instansi.store') }}">
      @csrf
      <div class="fgr">
        <div class="fg2 s2"><label>Nama Instansi *</label><input type="text" name="nama" required placeholder="Contoh: DUKCAPIL"></div>
        <div class="fg2 s2"><label>URL / Link Instansi *</label><input type="url" name="url" required placeholder="https://dukcapil.bengkulukota.go.id"></div>
        <div class="fg2"><label>Icon (Font Awesome)</label><input type="text" name="icon" placeholder="fas fa-building-columns" value="fas fa-building"></div>
        <div class="fg2"><label>Urutan</label><input type="number" name="urutan" value="0"></div>
        <div class="fg2"><label>Status</label>
          <select name="status"><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
        </div>
      </div>
      <button type="submit" class="btn bp"><i class="fas fa-plus"></i> Tambah Instansi</button>
    </form>
  </div>
  <div class="card">
    <div class="ch"><h3>Daftar Instansi ({{ $instansi->count() }})</h3></div>
    <p style="font-size:12px;color:#64748B;margin-bottom:12px;"><i class="fas fa-info-circle" style="color:#1565C0"></i> Instansi yang aktif akan tampil di bagian logobar website dan bisa diklik langsung oleh pengunjung.</p>
    <table>
      <thead><tr><th>Nama</th><th>Icon</th><th>URL</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($instansi as $inst)
        <tr>
          <td><strong>{{ $inst->nama }}</strong></td>
          <td><i class="{{ $inst->icon }}" style="font-size:18px;color:#1565C0"></i></td>
          <td><a href="{{ $inst->url }}" target="_blank" style="color:#1565C0;font-size:12px;">{{ mb_substr($inst->url,0,35) }}...</a></td>
          <td>{{ $inst->urutan }}</td>
          <td><span class="bge {{ $inst->status ? 'bs' : 'bdc' }}">{{ $inst->status ? 'Aktif' : 'Nonaktif' }}</span></td>
          <td>
            <button class="btn bo bsm" onclick="editInstansi({{ json_encode($inst) }})"><i class="fas fa-edit"></i></button>
            <form method="POST" action="{{ route('admin.instansi.destroy',$inst->id) }}" style="display:inline" onsubmit="return confirm('Hapus instansi ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn bd bsm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada instansi. Tambahkan instansi resmi di atas.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:500px;margin:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h3 style="font-family:'Roboto Condensed',sans-serif;font-size:18px;font-weight:900;color:#0D47A1;">Edit Instansi</h3>
      <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">✕</button>
    </div>
    <form id="editForm" method="POST">
      @csrf @method('PUT')
      <div class="fgr">
        <div class="fg2 s2"><label>Nama Instansi *</label><input type="text" id="eNama" name="nama" required></div>
        <div class="fg2 s2"><label>URL *</label><input type="url" id="eUrl" name="url" required></div>
        <div class="fg2"><label>Icon</label><input type="text" id="eIcon" name="icon"></div>
        <div class="fg2"><label>Urutan</label><input type="number" id="eUrutan" name="urutan"></div>
        <div class="fg2"><label>Status</label><select id="eStatus" name="status"><option value="1">Aktif</option><option value="0">Nonaktif</option></select></div>
      </div>
      <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan</button>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function editInstansi(i){
  document.getElementById('editModal').style.display='flex';
  document.getElementById('editForm').action='/admin/instansi/'+i.id;
  document.getElementById('eNama').value=i.nama;
  document.getElementById('eUrl').value=i.url;
  document.getElementById('eIcon').value=i.icon;
  document.getElementById('eUrutan').value=i.urutan;
  document.getElementById('eStatus').value=i.status;
}
function closeModal(){document.getElementById('editModal').style.display='none';}
</script>
@endpush
