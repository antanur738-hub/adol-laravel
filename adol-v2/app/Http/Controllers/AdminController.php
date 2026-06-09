<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class AdminController extends Controller
{
    /* ===================== DASHBOARD ===================== */
    public function dashboard()
    {
        $stats = [
            'fitur'       => DB::table('fitur')->count(),
            'faq'         => DB::table('faq')->count(),
            'ulasan'      => DB::table('ulasan_playstore')->count(),
            'tentang'     => DB::table('tentang')->count(),
            'instansi'    => DB::table('instansi')->count(),
            'kontak_baru' => DB::table('kontak')->where('status', 'baru')->count(),
        ];
        $recentKontak = DB::table('kontak')->orderByDesc('created_at')->limit(5)->get();
        return view('admin.dashboard', compact('stats', 'recentKontak'));
    }

    /* ===================== FITUR ===================== */
    public function fiturIndex()   { return view('admin.fitur', ['fitur' => DB::table('fitur')->orderBy('urutan')->get()]); }
    public function fiturStore(Request $r) {
        $r->validate(['nama' => 'required', 'deskripsi' => 'required']);
        DB::table('fitur')->insert(['nama'=>$r->nama,'deskripsi'=>$r->deskripsi,'icon'=>$r->icon??'fas fa-star','warna'=>$r->warna??'#1565C0','urutan'=>$r->urutan??0,'url_instansi'=>$r->url_instansi,'status'=>$r->status??1,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success', 'Fitur berhasil ditambahkan!');
    }
    public function fiturUpdate(Request $r, $id) {
        $r->validate(['nama' => 'required', 'deskripsi' => 'required']);
        DB::table('fitur')->where('id',$id)->update(['nama'=>$r->nama,'deskripsi'=>$r->deskripsi,'icon'=>$r->icon??'fas fa-star','warna'=>$r->warna??'#1565C0','urutan'=>$r->urutan??0,'url_instansi'=>$r->url_instansi,'status'=>$r->status??1,'updated_at'=>now()]);
        return back()->with('success', 'Fitur berhasil diperbarui!');
    }
    public function fiturDestroy($id) { DB::table('fitur')->where('id',$id)->delete(); return back()->with('success','Fitur dihapus!'); }
    public function fiturToggle($id)  { $f=DB::table('fitur')->where('id',$id)->first(); DB::table('fitur')->where('id',$id)->update(['status'=>$f->status?0:1]); return back()->with('success','Status diperbarui!'); }

    /* ===================== FAQ ===================== */
    public function faqIndex()   { return view('admin.faq', ['faq' => DB::table('faq')->orderBy('urutan')->orderBy('id')->get()]); }
    public function faqStore(Request $r) {
        $r->validate(['pertanyaan' => 'required', 'jawaban' => 'required']);
        DB::table('faq')->insert(['pertanyaan'=>$r->pertanyaan,'jawaban'=>$r->jawaban,'kategori'=>$r->kategori??'Umum','urutan'=>$r->urutan??0,'status'=>$r->status??1,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','FAQ ditambahkan!');
    }
    public function faqUpdate(Request $r, $id) {
        $r->validate(['pertanyaan' => 'required', 'jawaban' => 'required']);
        DB::table('faq')->where('id',$id)->update(['pertanyaan'=>$r->pertanyaan,'jawaban'=>$r->jawaban,'kategori'=>$r->kategori??'Umum','urutan'=>$r->urutan??0,'status'=>$r->status??1,'updated_at'=>now()]);
        return back()->with('success','FAQ diperbarui!');
    }
    public function faqDestroy($id) { DB::table('faq')->where('id',$id)->delete(); return back()->with('success','FAQ dihapus!'); }

    /* ===================== TENTANG ===================== */
    public function tentangIndex() { return view('admin.tentang', ['tentang' => DB::table('tentang')->orderBy('urutan')->get()]); }
    public function tentangStore(Request $r) {
        $r->validate(['judul' => 'required', 'konten' => 'required']);
        DB::table('tentang')->insert(['key_name'=>Str::slug($r->judul).'_'.time(),'judul'=>$r->judul,'konten'=>$r->konten,'icon'=>$r->icon??'fas fa-info','urutan'=>$r->urutan??0,'status'=>$r->status??1,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','Tentang Kami ditambahkan!');
    }
    public function tentangUpdate(Request $r, $id) {
        $r->validate(['judul' => 'required', 'konten' => 'required']);
        DB::table('tentang')->where('id',$id)->update(['judul'=>$r->judul,'konten'=>$r->konten,'icon'=>$r->icon??'fas fa-info','urutan'=>$r->urutan??0,'status'=>$r->status??1,'updated_at'=>now()]);
        return back()->with('success','Tentang Kami diperbarui!');
    }
    public function tentangDestroy($id) { DB::table('tentang')->where('id',$id)->delete(); return back()->with('success','Data dihapus!'); }

    /* ===================== BANTUAN ===================== */
    public function bantuanIndex() { return view('admin.bantuan', ['faq' => DB::table('faq')->where('status',1)->orderBy('urutan')->get()]); }

    /* ===================== ULASAN ===================== */
    public function ulasanIndex() { return view('admin.ulasan', ['ulasan' => DB::table('ulasan_playstore')->orderByDesc('tanggal_ulasan')->get()]); }
    public function ulasanStore(Request $r) {
        $r->validate(['ulasan' => 'required', 'rating' => 'required|integer|min:1|max:5']);
        DB::table('ulasan_playstore')->insert(['reviewer_alias'=>$r->reviewer_alias??'Pengguna Android','ulasan'=>$r->ulasan,'rating'=>$r->rating,'platform'=>$r->platform??'android','tanggal_ulasan'=>$r->tanggal_ulasan??null,'ditampilkan'=>$r->ditampilkan??1,'sumber_note'=>$r->sumber_note??'','created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','Ulasan ditambahkan!');
    }
    public function ulasanUpdate(Request $r, $id) {
        DB::table('ulasan_playstore')->where('id',$id)->update(['reviewer_alias'=>$r->reviewer_alias??'Pengguna Android','ulasan'=>$r->ulasan,'rating'=>$r->rating,'platform'=>$r->platform??'android','tanggal_ulasan'=>$r->tanggal_ulasan??null,'ditampilkan'=>$r->ditampilkan??1,'sumber_note'=>$r->sumber_note??'','updated_at'=>now()]);
        return back()->with('success','Ulasan diperbarui!');
    }
    public function ulasanDestroy($id) { DB::table('ulasan_playstore')->where('id',$id)->delete(); return back()->with('success','Ulasan dihapus!'); }

    /* ===================== KONTAK ===================== */
    public function kontakIndex() { return view('admin.kontak', ['kontak' => DB::table('kontak')->orderByDesc('created_at')->get()]); }
    public function kontakBaca($id) { DB::table('kontak')->where('id',$id)->update(['status'=>'dibaca']); return back()->with('success','Pesan ditandai dibaca.'); }
    public function kontakDestroy($id) { DB::table('kontak')->where('id',$id)->delete(); return back()->with('success','Pesan dihapus.'); }

    /* ===================== PLAY STORE ===================== */
    public function playstoreIndex() { return view('admin.playstore', ['psInfo' => DB::table('playstore_info')->get()]); }
    public function playstoreUpdate(Request $r) {
        foreach ($r->ps ?? [] as $key => $val) {
            DB::table('playstore_info')->where('metric_key',$key)->update(['metric_value'=>$val,'per_tanggal'=>$r->pst[$key]??now()->toDateString(),'updated_at'=>now()]);
        }
        return back()->with('success','Data Play Store diperbarui!');
    }

    /* ===================== SETTINGS ===================== */
    public function settingsIndex() {
        $settings = DB::table('settings')->orderBy('group_name')->orderBy('id')->get();
        return view('admin.settings', compact('settings'));
    }
    public function settingsUpdate(Request $r) {
        foreach ($r->setting ?? [] as $key => $val) {
            DB::table('settings')->where('key_name',$key)->update(['value' => $val]);
        }
        return back()->with('success','Pengaturan disimpan!');
    }
    public function uploadBackground(Request $r) {
        $r->validate(['background' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120']);
        $old = DB::table('settings')->where('key_name','hero_background')->value('value');
        if ($old) Storage::disk('public')->delete(str_replace('/storage/','',$old));
        $path = $r->file('background')->store('backgrounds','public');
        $url  = Storage::url($path);
        DB::table('settings')->where('key_name','hero_background')->update(['value' => $url]);
        return back()->with('success','Background berhasil diupload!');
    }
    public function deleteBackground() {
        $old = DB::table('settings')->where('key_name','hero_background')->value('value');
        if ($old) Storage::disk('public')->delete(str_replace('/storage/','',$old));
        DB::table('settings')->where('key_name','hero_background')->update(['value' => null]);
        return back()->with('success','Background dihapus, kembali ke warna biru.');
    }

    /* ===================== MEDIA (ZIP UPLOAD) ===================== */
    public function mediaIndex() {
        $files = [];
        $mediaPath = storage_path('app/public/media');
        if (is_dir($mediaPath)) {
            foreach (glob($mediaPath.'/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) as $f) {
                $files[] = [
                    'name' => basename($f),
                    'url'  => Storage::url('media/'.basename($f)),
                    'size' => round(filesize($f)/1024, 1).' KB',
                    'time' => date('d/m/Y H:i', filemtime($f)),
                ];
            }
        }
        return view('admin.media', compact('files'));
    }

    public function mediaUploadZip(Request $r) {
        $r->validate(['zip_file' => 'required|file|mimes:zip|max:51200']);

        $zip = new ZipArchive();
        if ($zip->open($r->file('zip_file')->getRealPath()) !== true) {
            return back()->with('error', 'File ZIP tidak valid atau rusak.');
        }

        $allowed  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $mediaDir = storage_path('app/public/media');

        // FIXED: Gunakan @mkdir agar tidak error jika folder sudah ada
        if (!file_exists($mediaDir)) {
            @mkdir($mediaDir, 0755, true);
        }

        $count = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            // Skip folder/entry kosong
            if (substr($name, -1) === '/') continue;

            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) continue;

            $safe = Str::slug(pathinfo($name, PATHINFO_FILENAME)) . '-' . time() . '-' . $i . '.' . $ext;
            file_put_contents($mediaDir . '/' . $safe, $zip->getFromIndex($i));
            $count++;
        }

        $zip->close();

        if ($count === 0) {
            return back()->with('error', 'Tidak ada foto valid di dalam file ZIP. Pastikan format JPG, PNG, WEBP, atau GIF.');
        }

        return back()->with('success', "Berhasil mengupload {$count} foto dari file ZIP!");
    }

    public function mediaDelete($filename) {
        Storage::disk('public')->delete('media/' . basename($filename));
        return back()->with('success', 'Foto dihapus!');
    }

    /* ===================== INSTANSI ===================== */
    public function instansiIndex() { return view('admin.instansi', ['instansi' => DB::table('instansi')->orderBy('urutan')->get()]); }
    public function instansiStore(Request $r) {
        $r->validate(['nama' => 'required', 'url' => 'required|url']);
        DB::table('instansi')->insert(['nama'=>$r->nama,'icon'=>$r->icon??'fas fa-building','url'=>$r->url,'urutan'=>$r->urutan??0,'status'=>$r->status??1,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','Instansi ditambahkan!');
    }
    public function instansiUpdate(Request $r, $id) {
        $r->validate(['nama' => 'required', 'url' => 'required|url']);
        DB::table('instansi')->where('id',$id)->update(['nama'=>$r->nama,'icon'=>$r->icon??'fas fa-building','url'=>$r->url,'urutan'=>$r->urutan??0,'status'=>$r->status??1,'updated_at'=>now()]);
        return back()->with('success','Instansi diperbarui!');
    }
    public function instansiDestroy($id) { DB::table('instansi')->where('id',$id)->delete(); return back()->with('success','Instansi dihapus!'); }
}