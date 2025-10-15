@extends('layouts._app_content')

@section('title', 'Chi tiết từ điển')

@section('content')
<div class="container" style="max-width:700px;margin:auto;padding-top:40px;">
    <div class="card" style="border-radius:14px;box-shadow:0 8px 32px rgba(0,196,216,0.14), 0 1.5px 6px rgba(0,0,0,0.08);margin-bottom:32px;">
        <div class="card-header bg-white" style="border-radius:14px 14px 0 0;padding:28px 32px 0 32px;">
            <h2 style="color:#00C4D8;font-weight:700;font-size:2rem;margin-bottom:8px;">
                <i class="bi bi-book" style="margin-right:10px;font-size:2.2rem;"></i> {{ $dictionary->name }}
            </h2>
            <p style="color:#666;font-size:1.1rem;">{{ $dictionary->description }}</p>
        </div>
        <div class="card-body" style="padding:32px;">
            <h4 style="font-weight:600;font-size:1.2rem;">Danh sách thuật ngữ</h4>
            <ul class="list-group mb-4">
                @forelse($terms as $term)
                    <li class="list-group-item d-flex justify-content-between align-items-center" style="font-size:1.1rem;">
                        <span>{{ $term->term }}</span>
                        <a href="{{ route('show.term', $term->id) }}" class="btn btn-outline-primary btn-sm" style="border-radius:8px;">
                            Xem chi tiết
                        </a>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Chưa có thuật ngữ nào.</li>
                @endforelse
            </ul>
            @if($isOwner)
                <a href="{{ route('terms.write', $dictionary->id) }}" class="btn btn-primary" style="background:#00C4D8;border-radius:8px;min-width:140px;">
                    <i class="bi bi-plus-lg" style="margin-right:8px;"></i> Thêm thuật ngữ
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
