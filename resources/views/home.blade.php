@extends('layouts.app')

@section('title', 'Trang chủ - Term Manager')

@section('content')
<section id="hero-area" >
<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <div class="block wow fadeInUp" data-wow-delay=".3s">
                <!-- Slider -->
                <section class="cd-intro">
                    <h1 class="wow fadeInUp animated cd-headline slide" data-wow-delay=".4s" >
                    <span>WELCOME TO</span><br>
                    <span class="cd-words-wrapper">
                    <b class="is-visible">DICTIONARIES</b>
                        <b>TERMS</b>
                        <b>KNOWLEDGE HUB</b>
                    </span>
                    </h1>
                    </section> <!-- cd-intro -->
                    <!-- /.slider -->
                    <h2 class="wow fadeInUp animated" data-wow-delay=".6s" >
                         Discover and search for <b>dictionaries</b> and <b>terms</b> from various fields.<br>
                        You can also <b>create your own dictionaries</b> and <b>share terms</b> to help build a growing knowledge base for the community.
                    </h2>
                    <form action="#" method="GET" class="wow fadeInUp animated" data-wow-delay=".9s" style="max-width:700px;margin:auto;">
                        <div class="input-group" style="width:100%;">
                            <input type="text" id="search-input" name="q" class="form-control" placeholder="Search term and dictionary...." style="height:54px;font-size:20px;border-radius:2px;width:100%;">
                        </div>
                        <div id="search-results" class="hidden" style="background:#fff;box-shadow:0 2px 8px rgba(0,0,0,0.08);border-radius:2px;margin-top:2px;max-width:700px;margin:auto;position:relative;z-index:9999;border:1px solid #ccc;color:#222;"></div>

                        <script>
                        function escapeHTML(str = '') {
                            return String(str)
                                .replace(/&/g, '&amp;')
                                .replace(/</g, '&lt;')
                                .replace(/>/g, '&gt;')
                                .replace(/"/g, '&quot;')
                                .replace(/'/g, '&#39;');
                        }

                        function displaySearchResults(data, resultsElement) {
                            const terms = data.terms || [];
                            const dictionaries = data.dictionaries || [];
                            
                            if (terms.length === 0 && dictionaries.length === 0) {
                                resultsElement.innerHTML = '<div class="no-results">No results found</div>';
                            } else {
                                let html = '';
                                
                                // Nhóm thuật ngữ
                                if (terms.length > 0) {
                                    html += `
                                        <div class="result-box">
                                            <div class="result-header">Term (${terms.length})</div>
                                            ${terms.map(term => `
                                                <div class="result-item" onclick="selectItem('${term.url}')" title="Click for details">
                                                    <div class="result-title">${term.title}</div>
                                                    <div class="result-desc">${term.description}</div>
                                                    <div class="result-author">Author: ${term.author}</div>
                                                </div>
                                            `).join('')}
                                        </div>
                                    `;
                                }
                                
                                // Nhóm từ điển
                                if (dictionaries.length > 0) {
                                    html += `
                                        <div class="result-box">
                                            <div class="result-header">Dictionary (${dictionaries.length})</div>
                                            ${dictionaries.map(dict => `
                                                <div class="result-item" onclick="selectItem('${dict.url}')" title="Click for details">
                                                    <div class="result-title">${dict.title}</div>
                                                    <div class="result-desc">${dict.description}</div>
                                                    <div class="result-author">Author: ${dict.author}</div>
                                                </div>
                                            `).join('')}
                                        </div>
                                    `;
                                }
                                
                                resultsElement.innerHTML = html;
                            }
                            resultsElement.classList.remove('hidden');
                        }



                        function selectItem(url) {
                            window.location.href = url;
                        }

                        document.addEventListener('DOMContentLoaded', function() {
                            const input = document.getElementById('search-input');
                            const results = document.getElementById('search-results');
                            let timer = null;
                            let controller = null;

                            input.addEventListener('input', function() {
                                clearTimeout(timer);
                                const query = input.value.trim();
                                if (query.length < 2) {
                                    if (controller) { controller.abort(); controller = null; }
                                    results.classList.add('hidden');
                                    results.innerHTML = '';
                                    return;
                                }

                                timer = setTimeout(async function() {
                                    // cancel previous
                                    if (controller) controller.abort();
                                    controller = new AbortController();
                                    const signal = controller.signal;

                                    // Prefer lấy URL từ data attribute (tránh hardcode)
                                    const baseFromAttr = input.dataset.url || '/search';
                                    const url = baseFromAttr + '?q=' + encodeURIComponent(query);

                                    try {
                                        const res = await fetch(url, {
                                            method: 'GET',
                                            headers: { 'Accept': 'application/json' },
                                            credentials: 'same-origin', // nếu cần cookie auth
                                            signal
                                        });

                                        // Debugging info — mở console để kiểm tra
                                        console.log('[search] status:', res.status, 'ok:', res.ok, 'content-type:', res.headers.get('content-type'), 'url:', res.url);

                                        // Lấy raw text để debug lỗi parse
                                        const raw = await res.text();
                                        console.log('[search] raw response (first 2000 chars):', raw.slice(0, 2000));

                                        // Thử parse JSON một cách an toàn
                                        let data;
                                        try {
                                            data = raw ? JSON.parse(raw) : {};
                                        } catch (err) {
                                            throw new Error('Invalid JSON from server: ' + err.message);
                                        }

                                        if (!res.ok) {
                                            // server trả lỗi kèm JSON (ví dụ { message: '...' })
                                            const msg = (data && data.message) ? data.message : `HTTP ${res.status}`;
                                            throw new Error(msg);
                                        }

                                        // Thành công — render kết quả
                                        displaySearchResults(data, results);

                                    } catch (err) {
                                        if (err.name === 'AbortError') {
                                            // request bị hủy, không cần show lỗi
                                            console.log('[search] aborted previous request');
                                            return;
                                        }
                                        console.error('[search] error:', err);
                                        results.innerHTML = `<div class="p-4 text-red-500 text-center">Lỗi khi tìm kiếm: ${escapeHTML(err.message)}</div>`;
                                        results.classList.remove('hidden');
                                    }
                                }, 400);
                            });

                            // Ẩn dropdown khi click ra ngoài
                            document.addEventListener('click', function(e) {
                                if (!results.contains(e.target) && e.target !== input) {
                                    results.classList.add('hidden');
                                }
                            });
                        });
                        </script>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section><!--/#main-slider-->

<!--
==================================================
About Section Start
================================================== -->
<section id="about">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6">
                <div class="block wow fadeInLeft" data-wow-delay=".3s" data-wow-duration="500ms">
                    <h2>
                    ABOUT ME
                    </h2>
                    <p>
                        Welcome to our Dictionary & Terminology platform. This is a place where you can easily 
                        <b>search for terms</b> and <b>explore dictionaries</b> across various fields of knowledge. 
                        Beyond that, you can also <b>create your own dictionaries</b> and share them with the community.
                    </p>
                    <p>
                            Our goal is to build an open and collaborative knowledge hub where learners, researchers, 
                            and professionals can connect through language and terminology. Together, we can make knowledge 
                            more accessible and meaningful for everyone.
                    </p>
                </div> 
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="block wow fadeInRight" data-wow-delay=".3s" data-wow-duration="500ms">
                    <img src="images/about/map2.jpg" alt="" style="width:588px ;height: 368px;">
                </div>
            </div>
        </div>
    </div>
</section> <!-- /#about -->

<section id="blog-grid">
  <div class="container">
            <div class="section-heading">
            <h1 class="title wow fadeInDown" data-wow-delay=".3s">Lasted Dictionary</h1>
            <p class="wow fadeInDown" data-wow-delay=".5s">
                Explore the most recently created dictionaries shared by our community. 
                Each dictionary brings together unique terms and definitions from different fields of knowledge.
        </div>
    <div class="row">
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
              <a href="{{ route('dictionary.terms', ['id' => $dictionary->id]) }}" class="btn btn-dafault btn-details">Xem từ điển</a>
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
<!--
==================================================
Portfolio Section Start
================================================== -->
<section id="works" class="works">
    <div class="container">
        <div class="section-heading">
            <h1 class="title wow fadeInDown" data-wow-delay=".3s">Highlighted Terms</h1>
            <p class="wow fadeInDown" data-wow-delay=".5s">
                A selection of highlighted terms that stand out in our dictionaries. 
                Explore popular concepts and expand your knowledge with ease.
            </p>
        </div>
        <div class="row">
            @forelse($terms as $term)
                @php $imgIndex = rand(1,6); @endphp
                <div class="col-sm-3 col-xs-12">
                    <figure class="wow fadeInLeft animated portfolio-item" data-wow-duration="500ms" data-wow-delay="0ms">
                        <figcaption>
                            <h4>
                                <a href="{{ route('show.term', ['id' => $term->id]) }}">{{ $term->term }}</a>
                            </h4>
                            <p><strong>Tác giả:</strong> {{ $term->author_name }}</p>
                            <p><strong>Từ điển:</strong> {{ $term->dictionary_name }}</p>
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
<style>
    /* Giữ tất cả cột bằng chiều cao nhau */
#works .portfolio-item {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    min-height: 140px; /* chiều cao tối thiểu để không bị lệch */
}

/* Giới hạn nội dung chữ dài */
#works figcaption h4 a,
#works figcaption p {
    display: -webkit-box;
    -webkit-line-clamp: 2;  /* chỉ hiện 2 dòng */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    word-break: break-word;
}

/* Đảm bảo các cột đều nhau khi trong .row */
#works .row > [class*='col-'] {
    display: flex;
}
#works .row > [class*='col-'] > figure {
    flex: 1;
}

</style>
<section id="feature">
    <div class="container">
        <div class="section-heading">
            <h1 class="title wow fadeInDown" data-wow-delay=".3s">Platform Statistics</h1>
            <p class="wow fadeInDown" data-wow-delay=".5s">
                Explore some key numbers that show how our dictionary & terminology platform is growing every day.
            </p>
        </div>
        <div class="row">
            <!-- Authors -->
            <div class="col-md-3 col-lg-3 col-xs-12">
                <div class="media wow fadeInUp animated" data-wow-duration="500ms" data-wow-delay="300ms">
                    <div class="media-left">
                        <div class="icon icon-circle">
                            <i class="ion-ios-people-outline"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Authors</h4>
                        <p>Over <b>120+</b> authors contributing knowledge.</p>
                    </div>
                </div>
            </div>
            <!-- Dictionaries -->
            <div class="col-md-3 col-lg-3 col-xs-12">
                <div class="media wow fadeInDown animated" data-wow-duration="500ms" data-wow-delay="600ms">
                    <div class="media-left">
                        <div class="icon icon-circle">
                            <i class="ion-ios-book-outline"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Dictionaries</h4>
                        <p>More than <b>50+</b> dictionaries available.</p>
                    </div>
                </div>
            </div>
            <!-- Terms -->
            <div class="col-md-3 col-lg-3 col-xs-12">
                <div class="media wow fadeInDown animated" data-wow-duration="500ms" data-wow-delay="900ms">
                    <div class="media-left">
                        <div class="icon icon-circle">
                            <i class="ion-ios-paper-outline"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Terms</h4>
                        <p>Contains <b>5,000+</b> terms across fields.</p>
                    </div>
                </div>
            </div>
            <!-- Suggested: Community -->
            <div class="col-md-3 col-lg-3 col-xs-12">
                <div class="media wow fadeInDown animated" data-wow-duration="500ms" data-wow-delay="1200ms">
                    <div class="media-left">
                        <div class="icon icon-circle">
                            <i class="ion-ios-world-outline"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Community</h4>
                        <p>A growing community of learners & sharers.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
 <!-- /#feature -->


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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
jQuery(document).ready(function($){
    // Lặp hiệu ứng đổi chữ
    var animationDelay = 2500;
    
    function hideWord($word) {
        var nextWord = takeNext($word);
        switchWord($word, nextWord);
    }

    function takeNext($word) {
        return (!$word.is(':last-child')) ? $word.next() : $word.parent().children().eq(0);
    }

    function switchWord($oldWord, $newWord) {
        $oldWord.removeClass('is-visible').addClass('is-hidden');
        $newWord.removeClass('is-hidden').addClass('is-visible');
    }

    // Kích hoạt vòng lặp đổi chữ
    setInterval(function(){
        hideWord($('.cd-words-wrapper .is-visible'));
    }, animationDelay);
});
</script>
            
