<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (password: password)
        DB::table('admin_users')->insert([
            'nama'       => 'Super Admin',
            'email'      => 'admin@adol.bengkulukota.go.id',
            'password'   => Hash::make('password'),
            'role'       => 'superadmin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Instansi Resmi
        $instansi = [
            ['nama'=>'DUKCAPIL',         'icon'=>'fas fa-building-columns', 'url'=>'https://dukcapil.bengkulukota.go.id',    'urutan'=>1],
            ['nama'=>'BPKAD',            'icon'=>'fas fa-coins',            'url'=>'https://bpkad.bengkulukota.go.id',       'urutan'=>2],
            ['nama'=>'Dinas Pendidikan', 'icon'=>'fas fa-graduation-cap',   'url'=>'https://disdik.bengkulukota.go.id',      'urutan'=>3],
            ['nama'=>'DINKES',           'icon'=>'fas fa-hospital',         'url'=>'https://dinkes.bengkulukota.go.id',      'urutan'=>4],
            ['nama'=>'PUPR',             'icon'=>'fas fa-road',             'url'=>'https://pupr.bengkulukota.go.id',        'urutan'=>5],
            ['nama'=>'DLH',              'icon'=>'fas fa-leaf',             'url'=>'https://dlh.bengkulukota.go.id',         'urutan'=>6],
        ];
        foreach($instansi as $i) {
            DB::table('instansi')->insert(array_merge($i, ['status'=>1,'created_at'=>now(),'updated_at'=>now()]));
        }

        // Fitur Layanan
        $fitur = [
            ['nama'=>'MPP Digital',      'deskripsi'=>'Mall Pelayanan Publik online. Urus KTP, KK, Akta, dan 50+ layanan tanpa antri panjang.','icon'=>'fas fa-building-columns','warna'=>'#1565C0','urutan'=>1,'url_instansi'=>'https://mpp.bengkulukota.go.id'],
            ['nama'=>'Pajak Online',     'deskripsi'=>'Bayar PBB, PKB, dan pajak daerah lainnya langsung dari HP Anda kapan saja.','icon'=>'fas fa-coins','warna'=>'#1565C0','urutan'=>2,'url_instansi'=>null],
            ['nama'=>'BAPOK Real-time',  'deskripsi'=>'Pantau harga bahan pokok terkini di pasar-pasar Kota Bengkulu setiap hari.','icon'=>'fas fa-basket-shopping','warna'=>'#1565C0','urutan'=>3,'url_instansi'=>null],
            ['nama'=>'Bantuan Sosial',   'deskripsi'=>'Cek status penerimaan bantuan sosial dan daftar program kesejahteraan kota.','icon'=>'fas fa-hand-holding-heart','warna'=>'#1565C0','urutan'=>4,'url_instansi'=>null],
            ['nama'=>'PPDB Online',      'deskripsi'=>'Pendaftaran Peserta Didik Baru secara digital. Pantau hasil seleksi real-time.','icon'=>'fas fa-graduation-cap','warna'=>'#1565C0','urutan'=>5,'url_instansi'=>'https://ppdb.bengkulukota.go.id'],
            ['nama'=>'CCTV Live',        'deskripsi'=>'Pantau kondisi lalu lintas dan keamanan kota melalui ratusan kamera CCTV.','icon'=>'fas fa-video','warna'=>'#1565C0','urutan'=>6,'url_instansi'=>null],
            ['nama'=>'WBS Pengaduan',    'deskripsi'=>'Laporkan masalah kota langsung ke pemerintah. Transparan dan terverifikasi.','icon'=>'fas fa-bullhorn','warna'=>'#1565C0','urutan'=>7,'url_instansi'=>null],
            ['nama'=>'Ngota AI',         'deskripsi'=>'Asisten virtual berbasis AI yang siap membantu 24 jam seputar layanan kota.','icon'=>'fas fa-robot','warna'=>'#1565C0','urutan'=>8,'url_instansi'=>null],
        ];
        foreach($fitur as $f) {
            DB::table('fitur')->insert(array_merge($f, ['status'=>1,'created_at'=>now(),'updated_at'=>now()]));
        }

        // FAQ
        $faq = [
            ['pertanyaan'=>'Apa itu aplikasi ADOL?','jawaban'=>'ADOL (Akses Awal) adalah Super App resmi Pemerintah Kota Bengkulu yang mengintegrasikan berbagai layanan publik dalam satu platform digital. Dengan ADOL, warga dapat mengakses layanan MPP, pajak, PPDB, pengaduan, informasi kota, dan masih banyak lagi.','kategori'=>'Umum','urutan'=>1],
            ['pertanyaan'=>'Apakah ADOL gratis?','jawaban'=>'Ya, ADOL sepenuhnya GRATIS untuk diunduh dan digunakan oleh seluruh warga Kota Bengkulu. Tidak ada biaya berlangganan apapun.','kategori'=>'Umum','urutan'=>2],
            ['pertanyaan'=>'Di mana saya bisa mengunduh ADOL?','jawaban'=>'ADOL tersedia di Google Play Store untuk pengguna Android dan App Store untuk pengguna iOS. Cari "ADOL Bengkulu" atau klik tombol unduh di halaman ini.','kategori'=>'Unduhan','urutan'=>3],
            ['pertanyaan'=>'Apakah data saya aman di ADOL?','jawaban'=>'Keamanan data warga adalah prioritas utama. Seluruh data dienkripsi dan disimpan di server pemerintah sesuai standar keamanan nasional dan peraturan perlindungan data.','kategori'=>'Keamanan','urutan'=>4],
            ['pertanyaan'=>'Bagaimana cara melaporkan masalah kota?','jawaban'=>'Gunakan fitur WBS di aplikasi ADOL. Isi formulir pengaduan, lampirkan foto jika perlu, kirim, dan pantau perkembangan dengan kode tiket yang diberikan.','kategori'=>'Fitur','urutan'=>5],
            ['pertanyaan'=>'Apakah ADOL tersedia 24 jam?','jawaban'=>'Ya! Layanan digital ADOL tersedia 24 jam sehari, 7 hari seminggu. Untuk layanan yang perlu verifikasi petugas, diproses pada hari dan jam kerja.','kategori'=>'Umum','urutan'=>6],
            ['pertanyaan'=>'Bagaimana jika saya lupa password?','jawaban'=>'Klik tombol Lupa Password di halaman login, masukkan NIK atau email terdaftar, ikuti petunjuk reset yang dikirim ke email Anda.','kategori'=>'Akun','urutan'=>7],
            ['pertanyaan'=>'Siapa yang bisa menggunakan ADOL?','jawaban'=>'Seluruh warga Kota Bengkulu yang memiliki KTP atau berdomisili di Kota Bengkulu dapat mendaftar dan menggunakan ADOL secara gratis.','kategori'=>'Umum','urutan'=>8],
        ];
        foreach($faq as $f) {
            DB::table('faq')->insert(array_merge($f, ['status'=>1,'created_at'=>now(),'updated_at'=>now()]));
        }

        // Ulasan
        $ulasan = [
            ['reviewer_alias'=>'Pengguna Android','ulasan'=>'Alhamdulillah, urus KTP sekarang bisa dari rumah lewat ADOL. Tidak perlu antri berjam-jam. Benar-benar membantu!','rating'=>5,'platform'=>'android','tanggal_ulasan'=>'2024-12-15','ditampilkan'=>1,'sumber_note'=>'Dikurasi dari ulasan publik Google Play Store. Nama dianonimkan.'],
            ['reviewer_alias'=>'Pengguna Android','ulasan'=>'Bayar pajak usaha jadi sangat mudah lewat ADOL. Dulu harus datang ke kantor, sekarang cukup 5 menit dari HP.','rating'=>5,'platform'=>'android','tanggal_ulasan'=>'2024-11-20','ditampilkan'=>1,'sumber_note'=>'Dikurasi dari ulasan publik Google Play Store. Nama dianonimkan.'],
            ['reviewer_alias'=>'Pengguna Android','ulasan'=>'Proses PPDB tahun ini jauh lebih tertib dan transparan berkat ADOL. Orang tua bisa pantau langsung hasilnya.','rating'=>5,'platform'=>'android','tanggal_ulasan'=>'2024-10-05','ditampilkan'=>1,'sumber_note'=>'Dikurasi dari ulasan publik Google Play Store. Nama dianonimkan.'],
            ['reviewer_alias'=>'Pengguna Android','ulasan'=>'WBS-nya mantap! Lapor jalan berlubang lewat ADOL, 3 hari kemudian sudah diperbaiki oleh dinas.','rating'=>5,'platform'=>'android','tanggal_ulasan'=>'2024-09-18','ditampilkan'=>1,'sumber_note'=>'Dikurasi dari ulasan publik Google Play Store. Nama dianonimkan.'],
            ['reviewer_alias'=>'Pengguna Android','ulasan'=>'Info harga bapok di ADOL sangat berguna. Bisa bandingkan harga sebelum belanja ke pasar.','rating'=>4,'platform'=>'android','tanggal_ulasan'=>'2024-08-30','ditampilkan'=>1,'sumber_note'=>'Dikurasi dari ulasan publik Google Play Store. Nama dianonimkan.'],
            ['reviewer_alias'=>'Pengguna Android','ulasan'=>'Kota Bengkulu makin maju dengan ADOL. Pelayanan publik jadi modern, transparan, dan mudah diakses.','rating'=>5,'platform'=>'android','tanggal_ulasan'=>'2024-07-12','ditampilkan'=>1,'sumber_note'=>'Dikurasi dari ulasan publik Google Play Store. Nama dianonimkan.'],
        ];
        foreach($ulasan as $u) {
            DB::table('ulasan_playstore')->insert(array_merge($u, ['created_at'=>now(),'updated_at'=>now()]));
        }

        // Tentang Kami
        DB::table('tentang')->insert([
            ['key_name'=>'visi','judul'=>'Visi','konten'=>'Menjadi Super App layanan publik terbaik dan terpercaya di Sumatera yang menghadirkan pemerintahan yang transparan, responsif, dan inklusif untuk seluruh warga Kota Bengkulu.','icon'=>'fas fa-eye','urutan'=>1,'status'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['key_name'=>'misi','judul'=>'Misi','konten'=>'Mengintegrasikan 50+ layanan publik dalam satu platform digital yang mudah diakses, aman, dan efisien. Mendekatkan pemerintah dengan warga melalui teknologi. Mendorong partisipasi aktif warga dalam pembangunan kota.','icon'=>'fas fa-bullseye','urutan'=>2,'status'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['key_name'=>'dikembangkan','judul'=>'Dikembangkan Oleh','konten'=>'ADOL dikembangkan oleh Dinas Komunikasi dan Informatika Kota Bengkulu bekerja sama dengan tim pengembang teknologi terpilih. Didukung penuh oleh Pemerintah Kota Bengkulu.','icon'=>'fas fa-code','urutan'=>3,'status'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['key_name'=>'penghargaan','judul'=>'Penghargaan','konten'=>'ADOL telah meraih berbagai penghargaan sebagai inovasi pelayanan publik terbaik di tingkat provinsi dan nasional, sebagai bukti komitmen Kota Bengkulu dalam transformasi digital.','icon'=>'fas fa-trophy','urutan'=>4,'status'=>1,'created_at'=>now(),'updated_at'=>now()],
        ]);

        // Play Store Info
        DB::table('playstore_info')->insert([
            ['metric_key'=>'total_installs','metric_label'=>'Total Instalasi','metric_value'=>'250.000+','metric_raw'=>250000,'sumber'=>'Google Play Console — Diskominfo Kota Bengkulu','per_tanggal'=>'2025-01-01','created_at'=>now(),'updated_at'=>now()],
            ['metric_key'=>'rating','metric_label'=>'Rating Aplikasi','metric_value'=>'4.8','metric_raw'=>48,'sumber'=>'Google Play Store — Halaman Publik Aplikasi ADOL','per_tanggal'=>'2025-01-01','created_at'=>now(),'updated_at'=>now()],
            ['metric_key'=>'total_reviews','metric_label'=>'Total Ulasan','metric_value'=>'12.000+','metric_raw'=>12000,'sumber'=>'Google Play Store — Halaman Publik','per_tanggal'=>'2025-01-01','created_at'=>now(),'updated_at'=>now()],
        ]);

        // Settings
        $settings = [
            ['key_name'=>'site_name',       'value'=>'ADOL',                        'label'=>'Nama Aplikasi',              'group_name'=>'general'],
            ['key_name'=>'site_tagline',    'value'=>'Super App Kota Bengkulu',     'label'=>'Tagline',                    'group_name'=>'general'],
            ['key_name'=>'site_fullname',   'value'=>'ADOL — Akses Awal Super App Kota Bengkulu','label'=>'Nama Lengkap', 'group_name'=>'general'],
            ['key_name'=>'playstore_url',   'value'=>'https://play.google.com/store/apps/details?id=id.go.bengkulukota.adol','label'=>'URL Play Store','group_name'=>'download'],
            ['key_name'=>'appstore_url',    'value'=>'https://apps.apple.com/id/app/adol',  'label'=>'URL App Store',     'group_name'=>'download'],
            ['key_name'=>'email_kontak',    'value'=>'adol@bengkulukota.go.id',     'label'=>'Email Kontak',               'group_name'=>'contact'],
            ['key_name'=>'telepon',         'value'=>'(0736) 21536',                'label'=>'Telepon',                    'group_name'=>'contact'],
            ['key_name'=>'alamat',          'value'=>'Jl. Jend. Sudirman No.9, Kota Bengkulu 38119','label'=>'Alamat',    'group_name'=>'contact'],
            ['key_name'=>'instagram',       'value'=>'https://instagram.com/pemkotbengkulu','label'=>'Instagram',          'group_name'=>'social'],
            ['key_name'=>'facebook',        'value'=>'https://facebook.com/pemkotbengkulu', 'label'=>'Facebook',           'group_name'=>'social'],
            ['key_name'=>'twitter',         'value'=>'https://twitter.com/pemkotbengkulu',  'label'=>'Twitter',            'group_name'=>'social'],
            ['key_name'=>'youtube',         'value'=>'https://youtube.com/@pemkotbengkulu', 'label'=>'YouTube',            'group_name'=>'social'],
            ['key_name'=>'hero_title',      'value'=>'Akses Semua Layanan Kota Bengkulu Dalam Satu App','label'=>'Judul Hero','group_name'=>'hero'],
            ['key_name'=>'tentang_desc',    'value'=>'ADOL (Akses Awal) adalah Super App resmi Pemerintah Kota Bengkulu yang hadir untuk mempermudah akses warga terhadap 50+ layanan publik kota dalam genggaman tangan.','label'=>'Deskripsi Tentang','group_name'=>'tentang'],
            ['key_name'=>'hero_background', 'value'=>'',                            'label'=>'Background Hero',            'group_name'=>'hero'],
        ];
        foreach($settings as $s) {
            DB::table('settings')->insert($s);
        }
    }
}
