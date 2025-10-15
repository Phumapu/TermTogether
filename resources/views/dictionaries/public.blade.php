@extends('layouts._app_content')


@section('content')

@endsection

<section class="global-page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="block">
                            <h2>Public Dictionary</h2>
                            <ol class="breadcrumb">
                                <li>
                                    <a href="index.html">
                                        <i class="ion-ios-home"></i>
                                        Home
                                    </a>
                                </li>
                                <li class="active">Public Dictionary</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
</section>


<!--=====================================
=            Full Width Blog            =
======================================-->

<section id="blog-grid">
  <div class="container">
    <div class="row">
    <!-- Sidebar danh mục -->
    <div class="col-md-3" style="padding-left:5px; max-width:230px; margin-left:-80px;">
      <div class="sidebar p-3" style="margin-top:-30px;">
        <h4 class="mb-3 text-center" style="font-size:18px;">Danh mục</h4>
        <ul class="list-group list-group-flush" style="font-size:15px;">
          <!-- Mục hiển thị tất cả -->
          <li class="list-group-item py-2 px-3">
            <a href="{{ route('public.term') }}" 
              style="text-decoration:none; color:#007bff; font-weight:500;">
              Tất cả
            </a>
          </li>

          <!-- Các danh mục -->
          @foreach($categories as $category)
            <li class="list-group-item py-2 px-3">
              <a href="{{ route('dictionary.byCategory', ['id' => $category->idCategories]) }}" 
                style="text-decoration:none; color:#333;">
                {{ $category->nameCategories }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

      @forelse($dictionaries as $dictionary)
        <div class="col-md-4">
          <article class="wow fadeInDown" data-wow-delay=".3s" data-wow-duration="500ms">
            <div class="blog-post-image">
              <img class="img-responsive" src="{{ asset('images/blog/post-1.jpg') }}" alt=""/>
            </div>
            <div class="blog-content">
              <h2 class="blogpost-title" 
                style="display:-webkit-box;
                    -webkit-line-clamp:1;
                    -webkit-box-orient:vertical;
                    overflow:hidden;
                    text-overflow:ellipsis;
                    height:1.5em;
                    line-height:1.5em;">
            <a href="{{ route('dictionary.terms', ['id' => $dictionary->id]) }}">{{ $dictionary->name }}</a>
            </h2>
              <div class="blog-meta">
                <span>{{ $dictionary->created_at->format('d/m/Y') }}</span>
                <span>by <a href="">{{ $dictionary->user->name ?? 'Không rõ' }}</a></span>
                <span><a href="#">{{ $dictionary->is_public ? 'Công khai' : 'Riêng tư' }}</a></span>
              </div>
              <p style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.5em;max-height:3em;height:3em;">{{ $dictionary->description }}</p>
              <a href="{{ route('dictionary.terms', ['id' => $dictionary->id]) }}" class="btn btn-dafault btn-details">Xem thuật ngữ</a>
            </div>
          </article>
        </div>
      @empty
        <div class="col-md-4 text-center" style="margin-top:70px;margin-left:300px;">
          <article class="wow fadeInDown" data-wow-delay=".3s" data-wow-duration="500ms">
          <p>Không có từ điển công khai nào.</p>
          </article>
        </div>

      @endforelse
    </div>
  </div>
</section>

            <!--
            ==================================================
            Call To Action Section Start
            ================================================== -->
<section id="call-to-action">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block text-center">
                    <h2 class="title wow fadeInDown" data-wow-delay=".3s" data-wow-duration="500ms">
                        Join Our Community
                    </h2>
                    <p class="wow fadeInDown" data-wow-delay=".5s" data-wow-duration="500ms">
                        Discover and contribute to over <strong>1,200 terms</strong> and 
                        <strong>35 dictionaries</strong>. Learn, share, and grow with us.
                    </p>
                    <a href="/register" class="btn btn-default btn-contact wow fadeInDown" 
                       data-wow-delay=".7s" data-wow-duration="500ms">
                        Sign Up for Free
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
