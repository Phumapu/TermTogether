@extends('layouts._app_content')

@section('content')
@endsection

<style>
/* --- Styles giống search-term của bạn --- */
.search-term form {
    display: flex;
    align-items: stretch;
}

.search-term .search-input {
    flex: 1;
    border-radius: 2px 0 0 2px;
    padding: 10px 15px;
    font-size: 1.6rem;
    border: 1px solid #ccc;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    height: 45px;
    box-sizing: border-box;
}

.search-term .search-btn {
    border-radius: 0 2px 2px 0;
    font-size: 1.6rem;
    padding: 0 20px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #00C4D8;
    background-color: #00C4D8;
    color: #fff;
    cursor: pointer;
    box-sizing: border-box;
}

.search-term .search-btn:hover {
    background-color: #00B3AA;
    transform: translateY(-1px);
}

.search-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: #fff;
    border: 1px solid #ccc;
    border-top: none;
    max-height: 250px;
    overflow-y: auto;
    list-style: none;
    margin: 0;
    padding: 0;
    z-index: 999;
    display: none;
    border-radius: 0 0 2px 2px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.search-dropdown li {
    padding: 10px 15px 10px 25px;
    cursor: pointer;
    font-size: 1.6rem;
    border-bottom: 1px solid #eee;
    text-align: left;
    color: #333;
    font-weight: normal;
}

.search-dropdown .header {
    font-weight: bold;
    background-color: #f7f7f7;
    color: #000;
    padding-left: 25px;
}

.search-dropdown li:last-child { border-bottom: none; }

.search-dropdown li:hover { background-color: #f0f0f0; }

@media (max-width: 576px) {
    .search-term form { flex-direction: column; }
    .search-term .search-input,
    .search-term .search-btn { width: 100%; border-radius: 2px; margin-bottom: 8px; }
    .search-term .search-btn { margin-bottom: 0; }
}
</style>

<section class="global-page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="block">
                    <h2>{{ $dictionary->name }}</h2>
                    <p>{{ $dictionary->description }}</p>
                    <ol class="breadcrumb justify-content-center">
                        <li>
                            <a href="{{ route('public.term') }}">
                                <i class="ion-ios-home"></i>
                                Danh sách từ điển
                            </a>
                        </li>
                        <li class="active">Thuật ngữ</li>
                    </ol>

                    <div class="search-term mt-3" style="display: inline-block; width: 100%; max-width: 450px; position: relative;">
                        <form action="{{ route('dictionary.terms', ['id' => $dictionary->id]) }}" method="GET" class="d-flex" autocomplete="off">
                            <input type="text" name="q" class="form-control search-input" placeholder="Tìm thuật ngữ..." id="searchInput" value="{{ request('q') }}">
                            <button type="submit" class="btn btn-primary search-btn">Search</button>
                        </form>

                        <!-- Dropdown gợi ý thuật ngữ -->
                        <ul id="searchDropdown" class="search-dropdown"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="works" class="works">
    <div class="container">
        <div class="row">
            @forelse($terms as $term)
                <div class="col-sm-3 col-xs-12">
                    <figure class="wow fadeInLeft animated portfolio-item">
                        <figcaption>
                            <h4>
                                <a href="{{ route('show.term', ['id' => $term->id]) }}">
                                    {{ $term->term }}
                                </a>
                            </h4>
                            <p>By: {{ $term->dictionary->user->name ?? $term->dictionary->user->name ?? 'Không rõ' }}</p>
                        </figcaption>
                    </figure>
                </div>
            @empty
                <div class="col-sm-12">
                    <p>Không có thuật ngữ nào.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-md-12">
                {{ $terms->links() }}
            </div>
        </div>
    </div>
</section>
<section id="blog-grid">
  <div class="container">
            <div class="section-heading">
            <h1 class="title wow fadeInDown" data-wow-delay=".3s">Suggested Dictionary</h1>
            <p class="wow fadeInDown" data-wow-delay=".5s">
                Explore the most recently created dictionaries shared by our community. 
                Each dictionary brings together unique terms and definitions from different fields of knowledge.
        </div>
    <div class="row">
      @forelse($dictionaries as $dictionary)
        <div class="col-md-4">
          <article class="wow fadeInDown" data-wow-delay=".3s" data-wow-duration="500ms">
            <div class="blog-post-image">
              <img class="img-responsive" src="{{ asset('images/blog/post-3.jpg') }}" alt=""/>
            </div>
            <div class="blog-content">
              <h2 class="blogpost-title">
                <a href="#">{{ $dictionary->name }}</a>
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
        <div class="col-md-12">
          <p>Không có từ điển công khai nào.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('searchInput');
    const dropdown = document.getElementById('searchDropdown');
    const dictionaryId = {{ $dictionary->id }};

    input.addEventListener('input', function() {
        const query = this.value.trim();
        if(!query) { dropdown.style.display = 'none'; return; }

        fetch(`/dictionary/${dictionaryId}/terms?autocomplete=1&q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                dropdown.innerHTML = '';
                if(data && data.length > 0){
                    const header = document.createElement('li');
                    header.textContent = 'Thuật ngữ';
                    header.classList.add('header');
                    dropdown.appendChild(header);

                    data.forEach(term => {
                        const li = document.createElement('li');
                        li.textContent = term.term;
                        li.addEventListener('click', () => {
                            window.location.href = "{{ route('show.term', ['id' => '__ID__']) }}".replace('__ID__', term.id);
                        });
                        dropdown.appendChild(li);
                    });

                    dropdown.style.display = 'block';
                } else {
                    dropdown.style.display = 'none';
                }
            });
    });

    document.addEventListener('click', function(e){
        if(e.target !== input && !dropdown.contains(e.target)){
            dropdown.style.display = 'none';
        }
    });
});
</script>
