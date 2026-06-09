@extends('admin.layout')
@section('title','Ulasan Play Store')
@section('content')

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-star" style="color:#D97706"></i> Kelola Ulasan</h3>
        <button class="btn bp" onclick="openModal('modalTambah')"><i class="fas fa-plus"></i> Tambah Ulasan</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Reviewer</th><th>Ulasan</th><th>Rating</th><th>Tanggal</th><th>Tampil</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @foreach($ulasan as $u)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $u->reviewer_alias }}</td>
                <td style="max-width:220px;font-size:12px;color:#64748B;">{{ Str::limit($u->ulasan,80) }}</td>
                <td>
                    @for($i=0;$i<$u->rating;$i++)
                        <i class="fas fa-star" style="color:#F59E0B;font-size:12px;"></i>
                    @endfor
                </td>
                <td style="font-size:12px;">
                    {{ $u->tanggal_ulasan ? \Carbon\Carbon::parse($u->tanggal_ulasan)->format('d/m/Y') : '-' }}
                </td>
                <td>
                    @if($u->ditampilkan)
                        <span style="background:#F0FDF4;color:#15803D;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Tampil</span>
                    @else
                        <span style="background:#F1F5F9;color:#64748B;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Sembunyikan</span>
                    @endif
                </td>
                <td style="display:flex;gap:6px;">
                    <button class="btn bo" style="font-size:12px;padding:6px 12px;"
                        data-id="{{ $u->id }}"
                        data-reviewer="{{ $u->reviewer_alias }}"
                        data-rating="{{ $u->rating }}"
                        data-ulasan="{{ $u->ulasan }}"
                        data-platform="{{ $u->platform }}"
                        data-tanggal="{{ $u->tanggal_ulasan }}"
                        data-ditampilkan="{{ $u->ditampilkan }}"
                        onclick="openEdit(this)">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.ulasan.destroy',$u->id) }}" onsubmit="return confirm('Hapus ulasan?')">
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
            <h3>Tambah Ulasan</h3>
            <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
        </div>
        <form method="POST" action="{{ route('admin.ulasan.store') }}">
            @csrf
            <div class="fgr">
                <div class="fg2"><label>Nama Reviewer</label><input type="text" name="reviewer_alias" value="Pengguna Android"></div>
                <div class="fg2"><label>Rating *</label>
                    <select name="rating" required>
                        <option value="5">★★★★★ (5)</option>
                        <option value="4">★★★★☆ (4)</option>
                        <option value="3">★★★☆☆ (3)</option>
                        <option value="2">★★☆☆☆ (2)</option>
                        <option value="1">★☆☆☆☆ (1)</option>
                    </select>
                </div>
            </div>
            <div class="fg2"><label>Ulasan *</label><textarea name="ulasan" rows="3" required></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>Platform</label>
                    <select name="platform">
                        <option value="android">Android</option>
                        <option value="ios">iOS</option>
                    </select>
                </div>
                <div class="fg2"><label>Tanggal</label><input type="date" name="tanggal_ulasan"></div>
            </div>
            <div class="fg2"><label>Tampilkan</label>
                <select name="ditampilkan">
                    <option value="1">Tampilkan</option>
                    <option value="0">Sembunyikan</option>
                </select>
            </div>
            <div class="fg2"><label>Sumber Note</label><input type="text" name="sumber_note" value="Dikurasi dari ulasan publik Google Play Store."></div>
            <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="modalEdit">
    <div class="modal">
        <div class="modal-head">
            <h3>Edit Ulasan</h3>
            <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
        </div>
        <form method="POST" id="formEdit">
            @csrf @method('PUT')
            <div class="fgr">
                <div class="fg2"><label>Nama Reviewer</label><input type="text" name="reviewer_alias" id="eRA"></div>
                <div class="fg2"><label>Rating</label>
                    <select name="rating" id="eRating">
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                    </select>
                </div>
            </div>
            <div class="fg2"><label>Ulasan</label><textarea name="ulasan" id="eUlasan" rows="3"></textarea></div>
            <div class="fgr">
                <div class="fg2"><label>Platform</label>
                    <select name="platform" id="ePlatform">
                        <option value="android">Android</option>
                        <option value="ios">iOS</option>
                    </select>
                </div>
                <div class="fg2"><label>Tanggal</label><input type="date" name="tanggal_ulasan" id="eTgl"></div>
            </div>
            <div class="fg2"><label>Tampilkan</label>
                <select name="ditampilkan" id="eDitampilkan">
                    <option value="1">Tampilkan</option>
                    <option value="0">Sembunyikan</option>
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
    var id          = btn.getAttribute('data-id');
    var reviewer    = btn.getAttribute('data-reviewer');
    var rating      = btn.getAttribute('data-rating');
    var ulasan      = btn.getAttribute('data-ulasan');
    var platform    = btn.getAttribute('data-platform');
    var tanggal     = btn.getAttribute('data-tanggal');
    var ditampilkan = btn.getAttribute('data-ditampilkan');

    document.getElementById('formEdit').action    = '/admin/ulasan/' + id;
    document.getElementById('eRA').value          = reviewer;
    document.getElementById('eRating').value      = rating;
    document.getElementById('eUlasan').value      = ulasan;
    document.getElementById('ePlatform').value    = platform;
    document.getElementById('eTgl').value         = tanggal || '';
    document.getElementById('eDitampilkan').value = ditampilkan;
    openModal('modalEdit');
}
</script>
@endpush