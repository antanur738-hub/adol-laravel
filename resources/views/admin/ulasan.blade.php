@extends('admin.layout')
@section('title','Manajemen Ulasan Play Store')
@section('content')
<div class="g2">
  <div class="card">
    <div class="ch"><h3>Tambah Ulasan</h3></div>
    <form method="POST" action="{{ route('admin.ulasan.store') }}">
      @csrf
      <div class="fg2"><label>Ulasan *</label><textarea name="ulasan" rows="3" required placeholder="Isi teks ulasan..."></textarea></div>
      <div class="fgr">
        <div class="fg2"><label>Nama Alias</label><input type="text" name="reviewer_alias" placeholder="Pengguna Android" value="Pengguna Android"></div>
        <div class="fg2"><label>Rating *</label>
          <select name="rating" required>
            <option value="5">★★★★★ (5)</option>
            <option value="4">★★★★☆ (4)</option>
            <option value="3">★★★☆☆ (3)</option>
            <option value="2">★★☆☆☆ (2)</option>
            <option value="1">★☆☆☆☆ (1)</option>
          </select>
        </div>
        <div class="fg2"><label>Platform</label>
          <select name="platform"><option value="android">Android</option><option value="ios">iOS</option></select>
        </div>
        <div class="fg2"><label>Tanggal Ulasan</label><input type="date" name="tanggal_ulasan"></div>
        <div class="fg2"><label>Tampilkan</label>
          <select name="ditampilkan"><option value="1">Ya</option><option value="0">Tidak</option></select>
        </div>
      </div>
      <div class="fg2"><label>Catatan Sumber</label><input type="text" name="sumber_note" value="Dikurasi dari ulasan publik Google Play Store. Nama dianonimkan."></div>
      <button type="submit" class="btn bp"><i class="fas fa-plus"></i> Tambah Ulasan</button>
    </form>
  </div>
  <div class="card">
    <div class="ch"><h3>Daftar Ulasan ({{ $ulasan->count() }})</h3></div>
    <table>
      <thead><tr><th>Ulasan</th><th>Rating</th><th>Platform</th><th>Tanggal</th><th>Tampil</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($ulasan as $u)
        <tr>
          <td>
            <div style="font-weight:600;font-size:12px;">{{ $u->reviewer_alias }}</div>
            <div style="font-size:12px;color:#475569;">{{ mb_substr($u->ulasan,0,60) }}...</div>
          </td>
          <td><span style="color:#FFC107;">{{ str_repeat('★',$u->rating) }}</span></td>
          <td><span class="bge bi">{{ $u->platform }}</span></td>
          <td style="font-size:12px;">{{ $u->tanggal_ulasan ? \Carbon\Carbon::parse($u->tanggal_ulasan)->format('d M Y') : '—' }}</td>
          <td><span class="bge {{ $u->ditampilkan ? 'bs' : 'bdc' }}">{{ $u->ditampilkan ? 'Ya' : 'Tidak' }}</span></td>
          <td>
            <button class="btn bo bsm" onclick="editUlasan({{ json_encode($u) }})"><i class="fas fa-edit"></i></button>
            <form method="POST" action="{{ route('admin.ulasan.destroy',$u->id) }}" style="display:inline" onsubmit="return confirm('Hapus ulasan ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn bd bsm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada ulasan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:540px;margin:20px;max-height:90vh;overflow-y:auto;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h3 style="font-family:'Roboto Condensed',sans-serif;font-size:18px;font-weight:900;color:#0D47A1;">Edit Ulasan</h3>
      <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">✕</button>
    </div>
    <form id="editForm" method="POST">
      @csrf @method('PUT')
      <div class="fg2"><label>Ulasan *</label><textarea id="eUlasan" name="ulasan" rows="3" required></textarea></div>
      <div class="fgr">
        <div class="fg2"><label>Nama Alias</label><input type="text" id="eAlias" name="reviewer_alias"></div>
        <div class="fg2"><label>Rating *</label>
          <select id="eRating" name="rating">
            <option value="5">★★★★★ (5)</option><option value="4">★★★★☆ (4)</option>
            <option value="3">★★★☆☆ (3)</option><option value="2">★★☆☆☆ (2)</option><option value="1">★☆☆☆☆ (1)</option>
          </select>
        </div>
        <div class="fg2"><label>Platform</label>
          <select id="ePlatform" name="platform"><option value="android">Android</option><option value="ios">iOS</option></select>
        </div>
        <div class="fg2"><label>Tanggal</label><input type="date" id="eTgl" name="tanggal_ulasan"></div>
        <div class="fg2"><label>Tampilkan</label>
          <select id="eTampil" name="ditampilkan"><option value="1">Ya</option><option value="0">Tidak</option></select>
        </div>
      </div>
      <div class="fg2"><label>Catatan Sumber</label><input type="text" id="eNote" name="sumber_note"></div>
      <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan</button>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function editUlasan(u){
  document.getElementById('editModal').style.display='flex';
  document.getElementById('editForm').action='/admin/ulasan/'+u.id;
  document.getElementById('eUlasan').value=u.ulasan;
  document.getElementById('eAlias').value=u.reviewer_alias;
  document.getElementById('eRating').value=u.rating;
  document.getElementById('ePlatform').value=u.platform;
  document.getElementById('eTgl').value=u.tanggal_ulasan||'';
  document.getElementById('eTampil').value=u.ditampilkan;
  document.getElementById('eNote').value=u.sumber_note||'';
}
function closeModal(){document.getElementById('editModal').style.display='none';}
</script>
@endpush
