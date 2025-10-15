@extends('layouts._app_content')

@section('content')
@endsection

<style>
.search-term form {
    display: flex;
    align-items: stretch; /* đảm bảo input + button cùng chiều cao */
}

.search-term .search-input {
    flex: 1;
    border-radius: 2px 0 0 2px;
    padding: 10px 15px;
    font-size: 1.6rem;
    border: 1px solid #ccc;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    height: 45px;
    box-sizing: border-box; /* quan trọng */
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
    box-sizing: border-box; /* quan trọng */
}


.search-term .search-btn:hover {
    background-color: #00B3AA;
    transform: translateY(-1px);
}

/* Dropdown gợi ý */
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

/* Khoảng cách nội dung sang phải */
.search-dropdown li {
    padding: 10px 15px 10px 25px; /* padding-left tăng lên */
    cursor: pointer;
    font-size: 1.6rem;
    border-bottom: 1px solid #eee;
    text-align: left; /* vẫn căn trái nhưng nội dung dịch sang phải */
}
/* Nội dung dropdown */
.search-dropdown li {
    padding: 10px 15px 10px 25px;
    cursor: pointer;
    font-size: 1.6rem;
    border-bottom: 1px solid #eee;
    text-align: left;
    color: #333;          /* chữ đậm, dễ đọc */
    font-weight: normal;  /* bình thường, không nhạt */
}

/* Tiêu đề nhóm */
.search-dropdown .header {
    font-weight: bold;
    background-color: #f7f7f7; /* sáng nhẹ */
    color: #000;                /* chữ đen, nổi bật */
    padding-left: 25px;
}

.search-dropdown li:last-child {
    border-bottom: none;
}

.search-dropdown li:hover {
    background-color: #f0f0f0;
}



/* Responsive: input + button chiếm toàn bộ trên màn hình nhỏ */
@media (max-width: 576px) {
    .search-term form {
        flex-direction: column;
    }
    .search-term .search-input,
    .search-term .search-btn {
        width: 100%;
        border-radius: 2px;
        margin-bottom: 8px;
    }
    .search-term .search-btn {
        margin-bottom: 0;
    }
}

</style>

<section class="global-page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="block">
                    <h2>List Term</h2>
                    <ol class="breadcrumb justify-content-center">
                        <li>
                            <a href="index.html">
                                <i class="ion-ios-home"></i>
                                Home
                            </a>
                        </li>
                        <li class="active">List Term</li>
                    </ol>

                    <div class="search-term mt-3" style="display: inline-block; width: 100%; max-width: 450px; position: relative;">
                    <form action="{{ route('terms.search') }}" method="GET" class="d-flex" autocomplete="off">
                        <input type="text" name="q" class="form-control search-input" placeholder="Tìm thuật ngữ..." id="searchInput">
                        <button type="submit" class="btn btn-primary search-btn">Search</button>
                    </form>


                        <!-- Dropdown gợi ý thuật ngữ + từ điển -->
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
                @php $imgIndex = rand(1,6); @endphp
                <div class="col-sm-4 col-xs-12">
                    <figure class="wow fadeInLeft animated portfolio-item" data-wow-duration="500ms" data-wow-delay="0ms">
                        <figcaption>
                        <h4>
                                <a href="{{ route('show.term', ['id' => $term['id']]) }}">
                                    {{ $term['term'] }}
                                </a>
                            </h4>
                            <p>Từ điển: {{ $term['dictionary']['name'] }}</p>
                            <p>By: {{ $term['author'] }}</p>
                        </figcaption>
                    </figure>
                </div>
            @empty
                <div class="col-sm-12">
                    <p>Không có thuật ngữ nào.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('searchInput');
    const dropdown = document.getElementById('searchDropdown');

    input.addEventListener('input', function() {
        const query = this.value.trim();
        if(!query) { 
            dropdown.style.display = 'none'; 
            return; 
        }

        fetch(`/terms/autocomplete?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                dropdown.innerHTML = '';
                if(data.length > 0){
                    const header = document.createElement('li');
                    header.textContent = 'Thuật ngữ';
                    header.classList.add('header');
                    dropdown.appendChild(header);

                    data.forEach(term => {
                        const li = document.createElement('li');
                        li.textContent = term.term;
                        li.addEventListener('click', () => {
                            window.location.href = term.url;
                        });
                        dropdown.appendChild(li);
                    });
                    dropdown.style.display = 'block';
                } else {
                    dropdown.style.display = 'none';
                }
            });
    });

    // Ẩn dropdown khi click ra ngoài
    document.addEventListener('click', function(e){
        if(e.target !== input && !dropdown.contains(e.target)){
            dropdown.style.display = 'none';
        }
    });
});

</script>
