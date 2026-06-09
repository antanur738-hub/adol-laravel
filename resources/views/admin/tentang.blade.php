@extends('admin.layout')
@section('title','Manajemen Tentang Kami')
@section('content')
<div class="g2">
  <div class="card">
    <div class="ch"><h3>Tambah Konten Tentang Kami</h3></div>
    <form method="POST" action="{{ route('admin.tentang.store') }}">
      @csrf
      <div class="fgr">
        <div class="fg2 s2"><label>Judul *</label><input type="text" name="judul" required placeholder="Contoh: Visi"></div>
        <div class="fg2 s2"><label>Konten *</label><textarea name="konten" rows="4" required placeholder="Isi konten..."></textarea></div>
        <div class="fg2"><label>Icon (Font Awesome)</label><input type="text" name="icon" placeholder="fas fa-eye" value="fas fa-info"></div>
        <div class="fg2"><label>Urutan</label><input type="number" name="urutan" value="0"></div>
        <div class="fg2"><label>Status</label>
          <select name="status"><option value="1">Tampil</option><option value="0">Sembunyikan</option></select>
        </div>
      </div>
      <button type="submit" class="btn bp"><i class="fas fa-plus"></i> Tambah</button>
    </form>
  </div>
  <div class="card">
    <div class="ch"><h3>Daftar Konten ({{ $tentang->count() }})</h3></div>
    <table>
      <thead><tr><th>Judul</th><th>Icon</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($tentang as $t)
        <tr>
          <td>
            <strong>{{ $t->judul }}</strong>
            <div style="font-size:11px;color:#94a3b8;margin-top:2px;">{{ mb_substr($t->konten,0,60) }}...</div>
          </td>
          <td><i class="{{ $t->icon }}" style="font-size:18px;color:#1565C0"></i></td>
          <td>{{ $t->urutan }}</td>
          <td><span class="bge {{ $t->status ? 'bs' : 'bdc' }}">{{ $t->status ? 'Tampil' : 'Disembunyikan' }}</span></td>
          <td>
            <button class="btn bo bsm" onclick="editTentang({{ json_encode($t) }})"><i class="fas fa-edit"></i></button>
            <form method="POST" action="{{ route('admin.tentang.destroy',$t->id) }}" style="display:inline" onsubmit="return confirm('Hapus konten ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn bd bsm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada konten tentang kami.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:500px;margin:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h3 style="font-family:'Roboto Condensed',sans-serif;font-size:18px;font-weight:900;color:#0D47A1;">Edit Tentang Kami</h3>
      <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">✕</button>
    </div>
    <form id="editForm" method="POST">
      @csrf @method('PUT')
      <div class="fg2"><label>Judul *</label><input type="text" id="eJudul" name="judul" required></div>
      <div class="fg2"><label>Konten *</label><textarea id="eKonten" name="konten" rows="4" required></textarea></div>
      <div class="fgr">
        <div class="fg2"><label>Icon</label><input type="text" id="eIcon" name="icon"></div>
        <div class="fg2"><label>Urutan</label><input type="number" id="eUrutan" name="urutan"></div>
        <div class="fg2"><label>Status</label><select id="eStatus" name="status"><option value="1">Tampil</option><option value="0">Sembunyikan</option></select></div>
      </div>
      <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan</button>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function editTentang(t){
  document.getElementById('editModal').style.display='flex';
  document.getElementById('editForm').action='/admin/tentang/'+t.id;
  document.getElementById('eJudul').value=t.judul;
  document.getElementById('eKonten').value=t.konten;
  document.getElementById('eIcon').value=t.icon;
  document.getElementById('eUrutan').value=t.urutan;
  document.getElementById('eStatus').value=t.status;
}
function closeModal(){document.getElementById('editModal').style.display='none';}
</script>
@endpush
