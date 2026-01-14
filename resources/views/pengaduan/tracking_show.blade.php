{{-- resources/views/pengaduan/tracking_show.blade.php --}}
@extends('layouts.adminlte')
@section('page','Tracking #'.$p->id)
@section('content')
@include('pengaduan.show', ['pengaduan'=>$p]) {{-- Reuse tampilan detail (read-only) --}}
@endsection
