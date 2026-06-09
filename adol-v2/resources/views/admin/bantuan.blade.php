@extends('admin.layout')
@section('title','Preview Bantuan / FAQ')
@section('content')

<div class="card">
    <div class="ch">
        <h3><i class="fas fa-circle-question" style="color:#1565C0"></i> Preview Halaman Bantuan (FAQ Publik)</h3>
        <a href="{{ route('admin.faq.index') }}" class="btn bp"><i class="fas fa-pen"></i> Kelola FAQ</a>
    </div>

    @foreach($faq as $f)
    <div style="border:1px solid #E2E8F0;border-radius:12px;margin-bottom:10px;overflow:hidden;">
        <div style="padding:14px 18px;background:#F8FAFC;font-weight:600;font-size:14px;display:flex;justify-content:space-between;align-items:center;">
            <span>{{ $f->pertanyaan }}</span>
            <span style="background:#EFF6FF;color:#1565C0;padding:2px 10px;border-radius:20px;font-size:11px;">
                {{ $f->kategori }}
            </span>
        </div>
        <div style="padding:14px 18px;font-size:13.5px;color:#64748B;line-height:1.7;">
            {{ $f->jawaban }}
        </div>
    </div>
    @endforeach
</div>

@endsection