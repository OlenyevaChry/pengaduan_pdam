@props(['value'])
@php
  $map = [
    'diajukan'     => 'badge-diajukan',
    'ditugaskan'   => 'badge-ditugaskan',
    'diverifikasi' => 'badge-diverifikasi',
    'dikerjakan'   => 'badge-dikerjakan',
    'ditunda'      => 'badge-ditunda',
    'ditolak'      => 'badge-ditolak',
    'selesai'      => 'badge-selesai',
  ];
  $cls = $map[strtolower((string)$value)] ?? 'badge-secondary';
@endphp
<span class="badge badge-status {{ $cls }}">{{ ucfirst($value) }}</span>
