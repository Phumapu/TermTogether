
@extends('layouts._app_content')

@section('content')

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggles = document.querySelectorAll('.custom-dropdown-toggle');
    toggles.forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            var menu = this.parentNode.querySelector('.custom-dropdown-menu');
            var isOpen = menu.style.display === 'block';
            document.querySelectorAll('.custom-dropdown-menu').forEach(function(m) { m.style.display = 'none'; });
            menu.style.display = isOpen ? 'none' : 'block';
        });
    });
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.custom-dropdown')) {
            document.querySelectorAll('.custom-dropdown-menu').forEach(function(m) { m.style.display = 'none'; });
        }
    });
});
</script>

<section class="global-page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block">
                    <h2>{{ $dictionary->name }}</h2>
                    <p>{{ $dictionary->description }}</p>                
                    <ol class="breadcrumb" style="margin-top:15px;">
                        <li>
                        <a href="{{ route('author.dictionaries', $dictionary->id) }}">
                            <i class="ion-ios-home"></i>
                            List Dictionary of Author
                        </a>

                        </li>
                        <li class="active">Dictionary Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
@if(session('success'))
<div class="alert alert-success text-center" style="margin-top:20px;">
    {{ session('success') }}
</div>
@endif
<section id="works" class="works">
    <div class="container">

{{-- Thanh công cụ --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap" style="gap: 10px;margin-bottom: 24px;">

                      {{-- Nút thêm từ điển --}}
                  <a href="{{ route('terms.write', $dictionary->id) }}" 
                      class="btn btn-primary d-flex align-items-center justify-content-center"
                      style="background:#00C4D8; border:none; border-radius:2px;
                            white-space: nowrap; height:42px; padding:11px;padding-top: 13px; line-height:1;">
                      <i class="bi bi-plus-circle me-2"></i> Thêm thuật ngữ mới
                  </a>


                      {{-- Ô tìm kiếm --}}
                  <form action="#" method="GET" autocomplete="off"
                        style="display: flex; align-items: stretch; max-width: 350px; width: 100%;margin-left:170px;margin-top:-42px;">
                      
                      <input type="text" name="q" class="form-control" 
                            placeholder="Tìm kiếm thuật ngữ..."
                            style="border-radius:2px 0 0 2px; height: 42px;">

                      <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center" 
                              style="background:#00C4D8;border:none;border-radius:0 2px 2px 0; height: 42px;">
                          <i class="bi bi-search"></i>
                      </button>
                  </form>
                </div>


        {{-- Kiểm tra danh sách --}}
        @if($terms->isEmpty())
        <div class="text-center text-muted py-4">
            <i class="bi bi-journal-x" style="font-size:2rem;"></i>
            <p class="mt-2 mb-0">Chưa có thuật ngữ nào.</p>
        </div>
        @else
        {{-- Bảng danh sách thuật ngữ --}}
        <div class="table-responsive" style="margin-top:24px;">
      <table class="table table-bordered align-middle">
        <thead style="background:#00C4D8; color:#fff;">
          <tr class="text-center">
            <th style="width:60px;">STT</th>
            <th>Thuật ngữ</th>
            <th>Từ điển</th>
            <th style="width:150px;">Ngày tạo</th>
            <th style="width:280px;">Hành động</th>
          </tr>
        </thead>
        <tbody>
          @forelse($terms as $index => $term)
          <tr class="term-row" data-dictionary="{{ $term->dictionary_id }}">
            <td class="text-center">{{ $index + 1 }}</td>
            <td>
              <a href="{{ route('show.term', ['id' => $term->id]) }}" 
                 style="text-decoration:none; color:#00C4D8; font-weight:500;">
                {{ $term->term }}
              </a>
            </td>
            <td>{{ $term->dictionary->name ?? 'Không xác định' }}</td>
            <td class="text-center">{{ $term->created_at->format('d/m/Y') }}</td>
            <td class="text-center">
              <div class="d-flex justify-content-center align-items-center" style="gap:6px;">
                {{-- Nút xem --}}
                <a href="{{ route('show.term', ['id' => $term->id]) }}" 
                   class="btn btn-sm btn-outline-info" 
                   title="Xem">
                   <i class="bi bi-eye">Xem thuật ngữ</i>
                </a>

                {{-- Nút sửa --}}
                <a href="{{ route('terms.edit', ['term' => $term->id]) }}" 
                   class="btn btn-sm btn-outline-primary" 
                   title="Chỉnh sửa">
                   <i class="bi bi-pencil">Sửa</i>
                </a>

                {{-- Nút xóa --}}
                <form action="{{ route('terms.destroy', ['term' => $term->id]) }}" 
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                            onclick="return confirm('Bạn có chắc muốn xóa thuật ngữ này không?')" 
                            title="Xóa">
                        <i class="bi bi-trash">Xóa</i>
                    </button>
                </form>
              </div>
            </td>
          </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-3">
                Không có thuật ngữ nào.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
        </div>
        @endif
    </div> 
</section>


@endsection
