@extends('admin.layout')
@section('title','Instansi Resmi')
@section('content')

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-building" style="color:#1565C0"></i> Kelola Instansi Resmi</h3>
        <button class="btn bp" onclick="openModal('modalTambah')"><i class="fas fa-plus"></i> Tambah Instansi</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Nama</th><th>Icon</th><th>URL</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @foreach($instansi as $inst)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $inst->nama }}</strong></td>
                <td><i class="{{ $inst->icon }}"></i></td>
                <td style="font-size:12px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <a href="{{ $inst->url }}" target="_blank">{{ $inst->url }}</a>
                </td>
                <td>{{ $inst->urutan }}</td>
                <td>
                    @if($inst->status)
                        <span style="background:#F0FDF4;color:#15803D;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Aktif</span>
                    @else
                        <span style="background:#F1F5F9;color:#64748B;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Nonaktif</span>
                    @endif
                </td>
                <td style="display:flex;gap:6px;">
                    <button class="btn bo" style="font-size:12px;padding:6px 12px;"
                        data-id="{{ $inst->id }}"
                        data-nama="{{ $inst->nama }}"
                        data-icon="{{ $inst->icon }}"
                        data-url="{{ $inst->url }}"
                        data-urutan="{{ $inst->urutan }}"
                        data-status="{{ $inst->status }}"
                        onclick="openEdit(this)">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.instansi.destroy',$inst->id) }}" onsubmit="return confirm('Hapus instansi?')">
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
            <h3>Tambah Instansi</h3>
            <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
        </div>
        <form method="POST" action="{{ route('admin.instansi.store') }}">
            @csrf
            <div class="fgr">
                <div class="fg2"><label>Nama Instansi *</label><input type="text" name="nama" required></div>
                <div class="fg2"><label>Icon (FontAwesome)</label><input type="text" name="icon" value="fas fa-building" placeholder="fas fa-building"></div>
            </div>
            <div class="fg2"><label>URL *</label><input type="url" name="url" placeholder="https://..." required></div>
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
            <h3>Edit Instansi</h3>
            <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
        </div>
        <form method="POST" id="formEdit">
            @csrf @method('PUT')
            <div class="fgr">
                <div class="fg2"><label>Nama *</label><input type="text" name="nama" id="eN" required></div>
                <div class="fg2"><label>Icon</label><input type="text" name="icon" id="eI"></div>
            </div>
            <div class="fg2"><label>URL *</label><input type="url" name="url" id="eU" required></div>
            <div class="fgr">
                <div class="fg2"><label>Urutan</label><input type="number" name="urutan" id="eO"></div>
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
    var nama   = btn.getAttribute('data-nama');
    var icon   = btn.getAttribute('data-icon');
    var url    = btn.getAttribute('data-url');
    var urutan = btn.getAttribute('data-urutan');
    var status = btn.getAttribute('data-status');

    document.getElementById('formEdit').action = '/admin/instansi/' + id;
    document.getElementById('eN').value = nama;
    document.getElementById('eI').value = icon;
    document.getElementById('eU').value = url;
    document.getElementById('eO').value = urutan;
    document.getElementById('eS').value = status;
    openModal('modalEdit');
}
</script>
@endpush