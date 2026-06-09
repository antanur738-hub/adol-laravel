<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')->pluck('value', 'key_name');
        $fitur    = DB::table('fitur')->where('status', 1)->orderBy('urutan')->get();
        $faq      = DB::table('faq')->where('status', 1)->orderBy('urutan')->get();
        $faqKats  = DB::table('faq')->where('status', 1)->distinct()->orderBy('kategori')->pluck('kategori');
        $tentang  = DB::table('tentang')->where('status', 1)->orderBy('urutan')->get();
        $ulasan   = DB::table('ulasan_playstore')->where('ditampilkan', 1)->orderByDesc('tanggal_ulasan')->limit(6)->get();
        $psMap    = DB::table('playstore_info')->get()->keyBy('metric_key');
        $instansi = DB::table('instansi')->where('status', 1)->orderBy('urutan')->get();

        return view('home', compact('settings','fitur','faq','faqKats','tentang','ulasan','psMap','instansi'));
    }

    public function kontak(Request $request)
    {
        $request->validate([
            'kontak_nama'  => 'required|string|max:100',
            'kontak_pesan' => 'required|string',
        ]);
        DB::table('kontak')->insert([
            'nama'       => $request->kontak_nama,
            'email'      => $request->kontak_email,
            'subjek'     => $request->kontak_subjek,
            'pesan'      => $request->kontak_pesan,
            'created_at' => now(),
        ]);
        return back()->with('kontak_success', true);
    }
}