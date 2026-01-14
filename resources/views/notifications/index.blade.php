@extends('layouts.adminlte')
@section('page', 'Notifikasi')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>Notifikasi</strong>
    <form method="POST" action="{{ route('notifications.read_all') }}">
      @csrf
      <button class="btn btn-sm btn-outline-primary">Tandai semua dibaca</button>
    </form>
  </div>
  <div class="card-body p-0">
    @if($notifications->isEmpty())
      <p class="p-3 text-muted mb-0">Belum ada notifikasi.</p>
    @else
      <ul class="list-group list-group-flush">
        @foreach($notifications as $n)
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div class="{{ $n->read_at ? 'text-muted' : '' }}">
                <strong>{{ $n->data['title'] ?? ($n->data['subject'] ?? 'Notifikasi') }}</strong>
                <div class="small">
                  {{ $n->data['message'] ?? $n->data['body'] ?? $n->data['text'] ?? '-' }}
                </div>
              </div>
              <div class="text-muted small mt-1">{{ $n->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div>
              @if(is_null($n->read_at))
                <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                  @csrf
                  <button class="btn btn-sm btn-outline-secondary">Tandai dibaca</button>
                </form>
              @else
                <span class="badge badge-light">Terbaca</span>
              @endif
            </div>
          </li>
        @endforeach
      </ul>
      <div class="p-2">
        {{ $notifications->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
