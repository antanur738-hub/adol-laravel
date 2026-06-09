@extends('admin.layout')
@section('title','Pesan Masuk')
@section('content')

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-envelope" style="color:#1565C0"></i> Pesan Masuk dari Pengunjung</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Nama</th><th>Subjek</th><th>Pesan</th><th>Waktu</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($kontak as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $k->nama }}</strong><br>
                    <span style="font-size:12px;color:#94a3b8;">{{ $k->email }}</span>
                </td>
                <td>{{ $k->subjek ?? '-' }}</td>
                <td style="max-width:220px;font-size:12px;color:#64748B;">{{ Str::limit($k->pesan,80) }}</td>
                <td style="font-size:12px;color:#64748B;">
                    {{ \Carbon\Carbon::parse($k->created_at)->format('d/m/Y H:i') }}
                </td>
                <td>
                    @if($k->status == 'baru')
                        <span style="background:#FEF2F2;color:#E53935;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Baru</span>
                    @else
                        <span style="background:#F0FDF4;color:#15803D;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">{{ ucfirst($k->status) }}</span>
                    @endif
                </td>
                <td style="display:flex;gap:6px;flex-wrap:wrap;">
                    @if($k->status == 'baru')
                    <form method="POST" action="{{ route('admin.kontak.baca',$k->id) }}">
                        @csrf @method('PATCH')
                        <button class="btn bs" style="font-size:12px;padding:6px 12px;"><i class="fas fa-check"></i> Baca</button>
                    </form>
                    @endif
                    <button class="btn bo" style="font-size:12px;padding:6px 12px;"
                        data-nama="{{ $k->nama }}"
                        data-pesan="{{ $k->pesan }}"
                        onclick="openPesan(this)">
                        <i class="fas fa-eye"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.kontak.destroy',$k->id) }}" onsubmit="return confirm('Hapus pesan?')">
                        @csrf @method('DELETE')
                        <button class="btn bd" style="font-size:12px;padding:6px 12px;"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#94a3b8;padding:30px;">Belum ada pesan masuk.</td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL PESAN --}}
<div class="modal-overlay" id="modalPesan">
    <div class="modal">
        <div class="modal-head">
            <h3 id="pesanNama">Pesan dari —</h3>
            <button class="modal-close" onclick="closeModal('modalPesan')">×</button>
        </div>
        <div id="pesanIsi" style="font-size:14px;line-height:1.7;color:#374151;white-space:pre-wrap;"></div>
    </div>
</div>

@endsection
@push('scripts')
<script>
function openPesan(btn) {
    var nama  = btn.getAttribute('data-nama');
    var pesan = btn.getAttribute('data-pesan');

    document.getElementById('pesanNama').textContent = 'Pesan dari ' + nama;
    document.getElementById('pesanIsi').textContent  = pesan;
    openModal('modalPesan');
}
</script>
@endpush