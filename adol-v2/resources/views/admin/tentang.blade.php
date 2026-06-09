@extends('admin.layout')
@section('title','Tentang Kami')
@section('content')

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-circle-info" style="color:#1565C0"></i> Konten Tentang Kami</h3>
        <button class="btn bp" onclick="openModal('modalTambah')"><i class="fas fa-plus"></i> Tambah</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Judul</th><th>Icon</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @foreach($tentang as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $t->judul }}</strong><br>
                    <span style="font-size:12px;color:#94a3b8;">{{ Str::limit($t->konten,60) }}</span>
                </td>
                <td><i class="{{ $t->icon }}"></i></td>
                <td>{{ $t->urutan }}</td>
                <td>
                    @if($t->status)
                        <span style="background:#F0FDF4;color:#15803D;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Aktif</span>
                    @else
                        <span style="background:#F1F5F9;color:#64748B;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Nonaktif</span>
                    @endif
                </td>
                <td style="display:flex;gap:6px;">
                    <button class="btn bo" style="font-size:12px;padding:6px 12px;"
                        data-id="{{ $t->id }}"
                        data-judul="{{ $t->judul }}"
                        data-icon="{{ $t->icon }}"
                        data-konten="{{ $t->konten }}"
                        data-urutan="{{ $t->urutan }}"
                        data-status="{{ $t->status }}"
                        onclick="openEdit(this)">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.tentang.destroy',$t->id) }}" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button class="btn bd" style="font-size:12px;padding:6px 12px;"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal-overlay" id="modalTambah">
    <div class="modal">
        <div class="modal-head">
            <h3>Tambah Tentang</h3>
            <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
        </div>
        <form method="POST" action="{{ route('admin.tentang.store') }}">
            @csrf
            <div class="fgr">
                <div class="fg2"><label>Judul *</label><input type="text" name="judul" required></div>
                <div class="fg2"><label>Icon (FontAwesome)</label><input type="text" name="icon" value="fas fa-info" placeholder="fas fa-eye"></div>
            </div>
            <div class="fg2"><label>Konten *</label><textarea name="konten" rows="4" required></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>Urutan</label><input type="number" name="urutan" value="0"></div>
                <div class="fg2"><label>Status</label>
                    <select name="status">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="modalEdit">
    <div class="modal">
        <div class="modal-head">
            <h3>Edit Tentang</h3>
            <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
        </div>
        <form method="POST" id="formEdit">
            @csrf @method('PUT')
            <div class="fgr">
                <div class="fg2"><label>Judul *</label><input type="text" name="judul" id="eJ" required></div>
                <div class="fg2"><label>Icon</label><input type="text" name="icon" id="eI"></div>
            </div>
            <div class="fg2"><label>Konten *</label><textarea name="konten" id="eK" rows="4" required></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>Urutan</label><input type="number" name="urutan" id="eU"></div>
                <div class="fg2"><label>Status</label>
                    <select name="status" id="eS">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn bp"><i class="fas fa-save"></i> Perbarui</button>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
function openEdit(btn) {
    var id     = btn.getAttribute('data-id');
    var judul  = btn.getAttribute('data-judul');
    var icon   = btn.getAttribute('data-icon');
    var konten = btn.getAttribute('data-konten');
    var urutan = btn.getAttribute('data-urutan');
    var status = btn.getAttribute('data-status');

    document.getElementById('formEdit').action = '/admin/tentang/' + id;
    document.getElementById('eJ').value = judul;
    document.getElementById('eI').value = icon;
    document.getElementById('eK').value = konten;
    document.getElementById('eU').value = urutan;
    document.getElementById('eS').value = status;
    openModal('modalEdit');
}
</script>
@endpush