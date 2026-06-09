@extends('admin.layout')
@section('title','Manajemen FAQ')
@section('content')
<div class="g2">
  <div class="card">
    <div class="ch"><h3>Tambah FAQ Baru</h3></div>
    <form method="POST" action="{{ route('admin.faq.store') }}">
      @csrf
      <div class="fg2"><label>Pertanyaan *</label><input type="text" name="pertanyaan" required placeholder="Tulis pertanyaan..."></div>
      <div class="fg2"><label>Jawaban *</label><textarea name="jawaban" rows="4" required placeholder="Tulis jawaban lengkap..."></textarea></div>
      <div class="fgr">
        <div class="fg2"><label>Kategori</label>
          <select name="kategori">
            <option>Umum</option><option>Unduhan</option><option>Keamanan</option>
            <option>Fitur</option><option>Akun</option>
          </select>
        </div>
        <div class="fg2"><label>Urutan</label><input type="number" name="urutan" value="0"></div>
        <div class="fg2"><label>Status</label>
          <select name="status"><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
        </div>
      </div>
      <button type="submit" class="btn bp"><i class="fas fa-plus"></i> Tambah FAQ</button>
    </form>
  </div>
  <div class="card">
    <div class="ch"><h3>Daftar FAQ ({{ $faq->count() }})</h3></div>
    <table>
      <thead><tr><th>Pertanyaan</th><th>Kategori</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($faq as $f)
        <tr>
          <td>
            <div style="font-weight:600;font-size:13px;">{{ mb_substr($f->pertanyaan,0,60) }}{{ strlen($f->pertanyaan)>60?'...':'' }}</div>
            <div style="font-size:11px;color:#94a3b8;margin-top:2px;">{{ mb_substr($f->jawaban,0,50) }}...</div>
          </td>
          <td><span class="bge bi">{{ $f->kategori }}</span></td>
          <td>{{ $f->urutan }}</td>
          <td><span class="bge {{ $f->status ? 'bs' : 'bdc' }}">{{ $f->status ? 'Aktif' : 'Nonaktif' }}</span></td>
          <td>
            <button class="btn bo bsm" onclick="editFaq({{ json_encode($f) }})"><i class="fas fa-edit"></i></button>
            <form method="POST" action="{{ route('admin.faq.destroy',$f->id) }}" style="display:inline" onsubmit="return confirm('Hapus FAQ ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn bd bsm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada FAQ.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:540px;margin:20px;max-height:90vh;overflow-y:auto;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h3 style="font-family:'Roboto Condensed',sans-serif;font-size:18px;font-weight:900;color:#0D47A1;">Edit FAQ</h3>
      <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">✕</button>
    </div>
    <form id="editForm" method="POST">
      @csrf @method('PUT')
      <div class="fg2"><label>Pertanyaan *</label><input type="text" id="ePertanyaan" name="pertanyaan" required></div>
      <div class="fg2"><label>Jawaban *</label><textarea id="eJawaban" name="jawaban" rows="4" required></textarea></div>
      <div class="fgr">
        <div class="fg2"><label>Kategori</label>
          <select id="eKategori" name="kategori">
            <option>Umum</option><option>Unduhan</option><option>Keamanan</option>
            <option>Fitur</option><option>Akun</option>
          </select>
        </div>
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
function editFaq(f){
  document.getElementById('editModal').style.display='flex';
  document.getElementById('editForm').action='/admin/faq/'+f.id;
  document.getElementById('ePertanyaan').value=f.pertanyaan;
  document.getElementById('eJawaban').value=f.jawaban;
  document.getElementById('eKategori').value=f.kategori;
  document.getElementById('eUrutan').value=f.urutan;
  document.getElementById('eStatus').value=f.status;
}
function closeModal(){document.getElementById('editModal').style.display='none';}
</script>
@endpush
