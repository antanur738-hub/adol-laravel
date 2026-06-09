@extends('admin.layout')
@section('title','Media / Foto')
@section('content')

{{-- UPLOAD ZIP --}}
<div class="card" style="margin-bottom:20px;">
    <div class="ch">
        <h3><i class="fas fa-file-zipper" style="color:#1565C0"></i> Upload Foto via File ZIP</h3>
    </div>
    <p style="font-size:13px;color:#64748B;margin-bottom:16px;">
        Kumpulkan foto-foto kamu dalam satu file <strong>.zip</strong> lalu upload di sini.
        Sistem akan otomatis mengekstrak semua gambar (JPG, PNG, WEBP, GIF).
        Maks ukuran ZIP: <strong>50MB</strong>.
    </p>
    <form method="POST" action="{{ route('admin.media.upload-zip') }}" enctype="multipart/form-data">
        @csrf
        <div class="fg2" style="max-width:440px;">
            <label>Pilih File ZIP</label>
            <input type="file" name="zip_file" accept=".zip" required id="zipInput">
            <small style="color:#94a3b8;font-size:11px;">Format yang didukung di dalam ZIP: JPG, JPEG, PNG, WEBP, GIF</small>
        </div>
        <div id="zipInfo" style="display:none;background:#EFF6FF;border:1px solid #DBEAFE;border-radius:10px;padding:12px 16px;margin-bottom:14px;font-size:13px;color:#1565C0;"></div>
        <button type="submit" class="btn bp" id="btnUpload">
            <i class="fas fa-upload"></i> Upload &amp; Ekstrak ZIP
        </button>
    </form>
</div>

{{-- GALLERY --}}
<div class="card">
    <div class="ch">
        <h3><i class="fas fa-images" style="color:#1565C0"></i> Galeri Foto ({{ count($files) }} foto)</h3>
    </div>

    @if(empty($files))
    <div style="text-align:center;padding:48px;color:#94a3b8;">
        <i class="fas fa-images" style="font-size:48px;margin-bottom:16px;opacity:.3;display:block;"></i>
        <p>Belum ada foto. Upload file ZIP untuk menambahkan foto.</p>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;">
        @foreach($files as $file)
        <div style="border-radius:14px;overflow:hidden;border:1px solid #E2E8F0;background:#F8FAFC;">
            <img src="{{ $file['url'] }}"
                 alt="{{ $file['name'] }}"
                 style="width:100%;height:140px;object-fit:cover;display:block;cursor:pointer;"
                 data-url="{{ $file['url'] }}"
                 data-name="{{ $file['name'] }}"
                 onclick="previewImg(this)"
                 loading="lazy">
            <div style="padding:10px 12px;">
                <p style="font-size:11px;font-weight:600;color:#374151;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-bottom:2px;"
                   title="{{ $file['name'] }}">{{ $file['name'] }}</p>
                <p style="font-size:10px;color:#94a3b8;">{{ $file['size'] }} · {{ $file['time'] }}</p>
                <div style="display:flex;gap:6px;margin-top:8px;">
                    <button class="btn bo"
                            style="font-size:11px;padding:4px 10px;flex:1;"
                            data-url="{{ $file['url'] }}"
                            onclick="copyUrl(this)">
                        <i class="fas fa-link"></i> Salin URL
                    </button>
                    <form method="POST" action="{{ route('admin.media.delete', $file['name']) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="btn bd" style="font-size:11px;padding:4px 10px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- MODAL PREVIEW --}}
<div class="modal-overlay" id="modalPreview">
    <div class="modal" style="max-width:700px;">
        <div class="modal-head">
            <h3 id="previewName">Preview</h3>
            <button class="modal-close" onclick="closeModal('modalPreview')">×</button>
        </div>
        <img id="previewImg" src="" alt="" style="width:100%;border-radius:10px;max-height:500px;object-fit:contain;">
        <div style="margin-top:14px;display:flex;gap:10px;align-items:center;">
            <input type="text" id="previewUrl" readonly
                   style="flex:1;padding:9px 12px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:12px;color:#64748B;">
            <button class="btn bp" id="btnSalinPreview" onclick="copyUrlFromInput()">
                <i class="fas fa-copy"></i> Salin
            </button>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
document.getElementById('zipInput').addEventListener('change', function() {
    var f = this.files[0];
    if (f) {
        var mb = (f.size / 1048576).toFixed(2);
        document.getElementById('zipInfo').style.display = 'block';
        document.getElementById('zipInfo').innerHTML = '<i class="fas fa-file-zipper"></i> <strong>' + f.name + '</strong> — ' + mb + ' MB';
    }
});

function previewImg(img) {
    var url  = img.getAttribute('data-url');
    var name = img.getAttribute('data-name');
    document.getElementById('previewImg').src          = url;
    document.getElementById('previewName').textContent = name;
    document.getElementById('previewUrl').value        = url;
    openModal('modalPreview');
}

function copyUrl(btn) {
    var url = btn.getAttribute('data-url');
    navigator.clipboard.writeText(window.location.origin + url).then(function() {
        showToast('URL disalin!');
    });
}

function copyUrlFromInput() {
    var url = document.getElementById('previewUrl').value;
    navigator.clipboard.writeText(window.location.origin + url).then(function() {
        showToast('URL disalin!');
    });
}

function showToast(msg) {
    var el = document.createElement('div');
    el.textContent   = msg;
    el.style.cssText = 'position:fixed;bottom:20px;right:20px;background:#15803D;color:#fff;padding:12px 20px;border-radius:10px;font-size:14px;font-weight:600;z-index:9999;';
    document.body.appendChild(el);
    setTimeout(function() { el.remove(); }, 2500);
}

document.querySelector('form[action*="upload-zip"]').addEventListener('submit', function() {
    document.getElementById('btnUpload').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload & Mengekstrak...';
    document.getElementById('btnUpload').disabled  = true;
});
</script>
@endpush