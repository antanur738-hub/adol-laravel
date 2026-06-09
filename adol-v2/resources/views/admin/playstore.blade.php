@extends('admin.layout')
@section('title','Data Play Store')
@section('content')

<div class="card">
    <div class="ch">
        <h3><i class="fab fa-google-play" style="color:#34A853"></i> Update Data Play Store</h3>
    </div>
    <form method="POST" action="{{ route('admin.playstore.update') }}">
        @csrf
        <div class="fgr">
            @foreach($psInfo as $ps)
            <div class="fg2">
                <label>{{ $ps->metric_label }}</label>
                <input type="text" name="ps[{{ $ps->metric_key }}]" value="{{ $ps->metric_value }}">
                <input type="date" name="pst[{{ $ps->metric_key }}]" value="{{ $ps->per_tanggal }}" style="margin-top:6px;">
                <small style="color:#94a3b8;font-size:11px;">Sumber: {{ $ps->sumber }}</small>
            </div>
            @endforeach
        </div>
        <button type="submit" class="btn bp"><i class="fas fa-save"></i> Simpan Data Play Store</button>
    </form>
</div>

@endsection