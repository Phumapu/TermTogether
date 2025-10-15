@extends('layouts._app_content')

@section('content')

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dropdown toggle
    document.querySelectorAll('.custom-dropdown-toggle').forEach(function(toggle) {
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

    // Bộ lọc
    const filterSelect = document.getElementById('filter-dictionary');
    if(filterSelect){
        filterSelect.addEventListener('change', function() {
            const selected = this.value;
            document.querySelectorAll('.term-row').forEach(function(row){
                if(selected === 'all' || row.dataset.dictionary == selected){
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>

<section class="global-page-header">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block">
          <h2>Terms Management</h2>
          <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="ion-ios-home"></i> Dashboard</a></li>
            <li class="active">Terms Management</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-4">
  <div class="container">

    {{-- Thanh công cụ (chỉ có bộ lọc) --}}
    <div class="d-flex align-items-center justify-content-start mb-4" style="margin-top:24px;">
      <label for="filter-dictionary" class="me-2 fw-semibold">Lọc theo từ điển:</label>
      <select id="filter-dictionary" class="form-select" 
              style="max-width:250px; border-radius:2px; height:30px;">
          <option value="all">Tất cả</option>
          @foreach($dictionaries as $dict)
              <option value="{{ $dict->id }}">{{ $dict->name }}</option>
          @endforeach
      </select>
    </div>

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

  </div>
</section>

@endsection
