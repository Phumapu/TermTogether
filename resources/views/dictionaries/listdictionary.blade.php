@extends('layouts._app_content')

@section('content')

<section class="global-page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block">
                    <h2>Danh sách từ điển của tác giả</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('dashboard') }}">
                                <i class="ion-ios-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="active">Danh sách từ điển</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

@if(session('success'))
<div class="alert alert-success text-center mt-3">
    {{ session('success') }}
</div>
@endif

<section id="dictionary-list" style="padding: 40px 0;">
    <div class="container">
        <div class="card shadow border-0 rounded-3">
            <div class="card-body">

                {{-- Thanh công cụ --}}
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap" style="gap: 10px;margin-bottom: 24px;">

                      {{-- Nút thêm từ điển --}}
                  <a href="{{ route('dictionaries.create') }}" 
                      class="btn btn-primary d-flex align-items-center justify-content-center"
                      style="background:#00C4D8; border:none; border-radius:2px;
                            white-space: nowrap; height:42px; padding:11px;padding-top: 13px; line-height:1;">
                      <i class="bi bi-plus-circle me-2"></i> Thêm từ điển mới
                  </a>


                      {{-- Ô tìm kiếm --}}
                  <form action="#" method="GET" autocomplete="off"
                        style="display: flex; align-items: stretch; max-width: 350px; width: 100%;margin-left:155px;margin-top:-42px;">
                      
                      <input type="text" name="q" class="form-control" 
                            placeholder="Tìm kiếm từ điển..."
                            style="border-radius:2px 0 0 2px; height: 42px;">

                      <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center" 
                              style="background:#00C4D8;border:none;border-radius:0 2px 2px 0; height: 42px;">
                          <i class="bi bi-search"></i>
                      </button>
                  </form>
                </div>
                {{-- Danh sách từ điển --}}
                @if($dictionaries->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-journal-x" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0">Bạn chưa có từ điển nào.</p>
                    </div>
                @else
                {{-- Bảng danh sách từ điển --}}
                <div class="table-responsive" style="margin-top:24px;">
                  <table class="table table-bordered align-middle">
                    <thead style="background:#00C4D8; color:#fff;">
                      <tr class="text-center">
                        <th style="width:60px;">STT</th>
                        <th style="width:220px;">Tên từ điển</th>
                        <th>Mô tả</th>
                        <th style="width:150px;">Trạng thái</th>
                        <th style="width:150px;">Ngày tạo</th>
                        <th style="width:280px;">Hành động</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($dictionaries as $index => $dictionary)
                      <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td style="">{{ $dictionary->name }}</td>
                        <td style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                          {{ $dictionary->description ?? '—' }}
                        </td>
                        <td class="text-center">
                        @if($dictionary->is_public)
                            <span class="badge" style="background:#28a745; color:white; border-radius:20px;">Công khai</span>
                        @else
                            <span class="badge" style="background:#ff9800; color:white; border-radius:20px;">Riêng tư</span>
                        @endif
                        </td>
                        <td class="text-center">{{ $dictionary->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                          <div class="d-flex justify-content-center align-items-center" style="gap:6px;">
                            {{-- Nút xem thuật ngữ --}}
                            <a href="{{ route('author.dictionary.terms', ['id' => $dictionary->id]) }}" 
                              class="btn btn-sm btn-outline-info" 
                              title="Xem thuật ngữ">
                              <i class="bi bi-eye"> Xem thuật ngữ</i>
                            </a>

                            {{-- Nút sửa --}}
                            <a href="{{ route('dictionaries.edit', $dictionary->id) }}" 
                              class="btn btn-sm btn-outline-primary" 
                              title="Chỉnh sửa">
                              <i class="bi bi-pencil">Sửa</i>
                            </a>

                            {{-- Nút xóa --}}
                            <form action="{{ route('dictionaries.destroy', $dictionary->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Bạn có chắc muốn xóa từ điển này không?')" 
                                        title="Xóa">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="6" class="text-center text-muted py-3">
                          Không có từ điển nào.
                        </td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                @endif
            </div>
        </div>
    </div>
</section>



@endsection
