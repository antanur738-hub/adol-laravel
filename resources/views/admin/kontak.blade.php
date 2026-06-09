@extends('admin.layout')
@section('title','Pesan Masuk')
@section('content')
<div class="card">
  <div class="ch">
    <h3>Pesan Masuk ({{ $kontak->count() }})</h3>
  </div>
  <table>
    <thead>
      <tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Pesan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($kontak as $k)
      <tr style="{{ $k->status === 'baru' ? 'background:#F0F7FF;font-weight:600;' : '' }}">
        <td>{{ $k->nama }}</td>
        <td style="font-size:12px;">{{ $k->email ?: '—' }}</td>
        <td>{{ $k->subjek ?: '—' }}</td>
        <td style="font-size:12px;max-width:200px;">{{ mb_substr($k->pesan,0,80) }}{{ strlen($k->pesan)>80?'...':'' }}</td>
        <td style="font-size:12px;white-space:nowrap;">{{ \Carbon\Carbon::parse($k->created_at)->format('d M Y H:i') }}</td>
        <td><span class="bge {{ $k->status === 'baru' ? 'bdc' : ($k->status === 'dibaca' ? 'bi' : 'bs') }}">{{ $k->status }}</span></td>
        <td style="white-space:nowrap;">
          @if($k->status === 'baru')
          <form method="POST" action="{{ route('admin.kontak.baca',$k->id) }}" style="display:inline">
            @csrf @method('PATCH')
            <button type="submit" class="btn bo bsm" title="Tandai dibaca"><i class="fas fa-eye"></i></button>
          </form>
          @endif
          <button class="btn bo bsm" onclick="lihatPesan({{ json_encode($k) }})"><i class="fas fa-expand"></i></button>
          <form method="POST" action="{{ route('admin.kontak.destroy',$k->id) }}" style="display:inline" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn bd bsm"><i class="fas fa-trash"></i></button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:30px;">Belum ada pesan masuk.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- View Modal -->
<div id="viewModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:520px;margin:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h3 style="font-family:'Roboto Condensed',sans-serif;font-size:18px;font-weight:900;color:#0D47A1;">Detail Pesan</h3>
      <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">✕</button>
    </div>
    <div id="modalContent"></div>
  </div>
</div>
@endsection
@push('scripts')
<script>
function lihatPesan(k){
  document.getElementById('viewModal').style.display='flex';
  document.getElementById('modalContent').innerHTML=`
    <div style="display:grid;gap:12px;font-size:14px;">
      <div><strong style="color:#64748B;font-size:11px;text-transform:uppercase;">Nama</strong><div style="margin-top:3px;">${k.nama}</div></div>
      <div><strong style="color:#64748B;font-size:11px;text-transform:uppercase;">Email</strong><div style="margin-top:3px;">${k.email||'—'}</div></div>
      <div><strong style="color:#64748B;font-size:11px;text-transform:uppercase;">Subjek</strong><div style="margin-top:3px;">${k.subjek||'—'}</div></div>
      <div><strong style="color:#64748B;font-size:11px;text-transform:uppercase;">Pesan</strong>
        <div style="margin-top:6px;background:#F8FAFF;border:1px solid #DBEAFE;border-radius:10px;padding:14px;line-height:1.7;color:#374151;">${k.pesan}</div>
      </div>
      <div><strong style="color:#64748B;font-size:11px;text-transform:uppercase;">Tanggal</strong><div style="margin-top:3px;">${k.created_at}</div></div>
    </div>
  `;
}
function closeModal(){document.getElementById('viewModal').style.display='none';}
</script>
@endpush
