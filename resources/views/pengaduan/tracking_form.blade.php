{{-- resources/views/pengaduan/tracking_form.blade.php --}}
@extends('layouts.adminlte')
@section('page','Tracking Pengaduan')
@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('tracking.show','ID') }}" method="GET" onsubmit="this.action=this.action.replace('ID',document.getElementById('pid').value);">
      <div class="input-group">
        <input id="pid" type="number" class="form-control" placeholder="Masukkan ID Pengaduan" required>
        <div class="input-group-append">
          <button class="btn btn-primary">Lacak</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
