@extends('admin.layout')
@section('title','Fitur Layanan')
@section('content')

<style>
.badge-aktif    { background:#F0FDF4; color:#15803D; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.badge-nonaktif { background:#F1F5F9; color:#64748B; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; }
</style>

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-th-large" style="color:#1565C0"></i> Daftar Fitur Layanan</h3>
        <button class="btn bp" onclick="openModal('modalTambah')"><i class="fas fa-plus"></i> Tambah Fitur</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Icon</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($fitur as $f)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $f->nama }}</strong></td>
                <td style="max-width:220px;font-size:12px;color:#64748B;">{{ Str::limit($f->deskripsi,80) }}</td>
                <td><i class="{{ $f->icon }}"></i> <code style="font-size:11px;color:#94a3b8;">{{ $f->icon }}</code></td>
                <td>{{ $f->urutan }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.fitur.toggle',$f->id) }}">
                        @csrf @method('PATCH')
                        <button class="btn {{ $f->status ? 'bs' : 'bo' }}" style="font-size:11px;padding:4px 12px;">
                            {{ $f->status ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </form>
                </td>
                <td style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button class="btn bo" style="font-size:12px;padding:6px 12px;"
                        data-id="{{ $f->id }}"
                        data-nama="{{ $f->nama }}"
                        data-icon="{{ $f->icon }}"
                        data-deskripsi="{{ $f->deskripsi }}"
                        data-url="{{ $f->url_instansi }}"
                        data-urutan="{{ $f->urutan }}"
                        data-warna="{{ $f->warna }}"
                        data-status="{{ $f->status }}"
                        onclick="openEdit(this)">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.fitur.destroy',$f->id) }}" onsubmit="return confirm('Hapus fitur ini?')">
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
            <h3>Tambah Fitur</h3>
            <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
        </div>
        <form method="POST" action="{{ route('admin.fitur.store') }}">
            @csrf
            <div class="fgr">
                <div class="fg2"><label>Nama Fitur *</label><input type="text" name="nama" required></div>
                <div class="fg2"><label>Icon (FontAwesome)</label><input type="text" name="icon" value="fas fa-star" placeholder="fas fa-star"></div>
            </div>
            <div class="fg2"><label>Deskripsi *</label><textarea name="deskripsi" rows="3" required></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>URL Instansi (opsional)</label><input type="url" name="url_instansi" placeholder="https://..."></div>
                <div class="fg2"><label>Urutan</label><input type="number" name="urutan" value="0"></div>
            </div>
            <div class="fgr">
                <div class="fg2"><label>Warna</label><input type="color" name="warna" value="#1565C0"></div>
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
            <h3>Edit Fitur</h3>
            <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
        </div>
        <form method="POST" id="formEdit">
            @csrf @method('PUT')
            <div class="fgr">
                <div class="fg2"><label>Nama Fitur *</label><input type="text" name="nama" id="editNama" required></div>
                <div class="fg2"><label>Icon (FontAwesome)</label><input type="text" name="icon" id="editIcon"></div>
            </div>
            <div class="fg2"><label>Deskripsi *</label><textarea name="deskripsi" id="editDeskripsi" rows="3" required></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>URL Instansi</label><input type="url" name="url_instansi" id="editUrl"></div>
                <div class="fg2"><label>Urutan</label><input type="number" name="urutan" id="editUrutan"></div>
            </div>
            <div class="fgr">
                <div class="fg2"><label>Warna</label><input type="color" name="warna" id="editWarna"></div>
                <div class="fg2"><label>Status</label>
                    <select name="status" id="editStatus">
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
    var id       = btn.getAttribute('data-id');
    var nama     = btn.getAttribute('data-nama');
    var icon     = btn.getAttribute('data-icon');
    var deskripsi= btn.getAttribute('data-deskripsi');
    var url      = btn.getAttribute('data-url');
    var urutan   = btn.getAttribute('data-urutan');
    var warna    = btn.getAttribute('data-warna');
    var status   = btn.getAttribute('data-status');

    document.getElementById('formEdit').action = '/admin/fitur/' + id;
    document.getElementById('editNama').value      = nama;
    document.getElementById('editIcon').value      = icon;
    document.getElementById('editDeskripsi').value = deskripsi;
    document.getElementById('editUrl').value       = url || '';
    document.getElementById('editUrutan').value    = urutan;
    document.getElementById('editWarna').value     = warna || '#1565C0';
    document.getElementById('editStatus').value    = status;
    openModal('modalEdit');
}
</script>
@endpush