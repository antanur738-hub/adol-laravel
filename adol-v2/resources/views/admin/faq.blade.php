@extends('admin.layout')
@section('title','FAQ')
@section('content')

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-circle-question" style="color:#1565C0"></i> Kelola FAQ</h3>
        <button class="btn bp" onclick="openModal('modalTambah')"><i class="fas fa-plus"></i> Tambah FAQ</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pertanyaan</th>
                    <th>Kategori</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($faq as $f)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="max-width:300px;">{{ Str::limit($f->pertanyaan, 80) }}</td>
                <td>
                    <span style="background:#EFF6FF;color:#1565C0;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                        {{ $f->kategori }}
                    </span>
                </td>
                <td>{{ $f->urutan }}</td>
                <td>
                    @if($f->status)
                        <span style="background:#F0FDF4;color:#15803D;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Aktif</span>
                    @else
                        <span style="background:#F1F5F9;color:#64748B;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Nonaktif</span>
                    @endif
                </td>
                <td style="display:flex;gap:6px;">
                    <button class="btn bo" style="font-size:12px;padding:6px 12px;"
                        data-id="{{ $f->id }}"
                        data-pertanyaan="{{ $f->pertanyaan }}"
                        data-jawaban="{{ $f->jawaban }}"
                        data-kategori="{{ $f->kategori }}"
                        data-urutan="{{ $f->urutan }}"
                        data-status="{{ $f->status }}"
                        onclick="openEdit(this)">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.faq.destroy',$f->id) }}" onsubmit="return confirm('Hapus FAQ ini?')">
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
            <h3>Tambah FAQ</h3>
            <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
        </div>
        <form method="POST" action="{{ route('admin.faq.store') }}">
            @csrf
            <div class="fg2"><label>Pertanyaan *</label><input type="text" name="pertanyaan" required></div>
            <div class="fg2"><label>Jawaban *</label><textarea name="jawaban" rows="4" required></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>Kategori</label><input type="text" name="kategori" value="Umum" placeholder="Umum, Fitur, Akun..."></div>
                <div class="fg2"><label>Urutan</label><input type="number" name="urutan" value="0"></div>
            </div>
            <div class="fg2"><label>Status</label>
                <select name="status">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="modalEdit">
    <div class="modal">
        <div class="modal-head">
            <h3>Edit FAQ</h3>
            <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
        </div>
        <form method="POST" id="formEdit">
            @csrf @method('PUT')
            <div class="fg2"><label>Pertanyaan *</label><input type="text" name="pertanyaan" id="editP" required></div>
            <div class="fg2"><label>Jawaban *</label><textarea name="jawaban" id="editJ" rows="4" required></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>Kategori</label><input type="text" name="kategori" id="editK"></div>
                <div class="fg2"><label>Urutan</label><input type="number" name="urutan" id="editU"></div>
            </div>
            <div class="fg2"><label>Status</label>
                <select name="status" id="editS">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="btn bp"><i class="fas fa-save"></i> Perbarui</button>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
function openEdit(btn) {
    var id         = btn.getAttribute('data-id');
    var pertanyaan = btn.getAttribute('data-pertanyaan');
    var jawaban    = btn.getAttribute('data-jawaban');
    var kategori   = btn.getAttribute('data-kategori');
    var urutan     = btn.getAttribute('data-urutan');
    var status     = btn.getAttribute('data-status');

    document.getElementById('formEdit').action = '/admin/faq/' + id;
    document.getElementById('editP').value  = pertanyaan;
    document.getElementById('editJ').value  = jawaban;
    document.getElementById('editK').value  = kategori;
    document.getElementById('editU').value  = urutan;
    document.getElementById('editS').value  = status;
    openModal('modalEdit');
}
</script>
@endpush