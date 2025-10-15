@extends('layouts._app_content')



@section('content')

@endsection
<style>
    .portfolio-meta a {
    position: relative; /* đảm bảo không bị phần tử khác phủ */
    z-index: 2;
    pointer-events: auto; /* đảm bảo có thể click */
    color: #007bff; /* màu link */
    text-decoration: underline;
}
</style>
        <section class="global-page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="block">
                            <h2>{{ $term->term }}</h2>
                            <div class="portfolio-meta">
                                <span>Dec 11, 2020</span>|
                                <span>Từ điển: <a href="{{ route('dictionary.terms', ['id' => $term->dictionary->id ?? 0]) }}">
                                {{ $term->dictionary->name ?? 'Không rõ' }}
                                </a></span> |
                                <span>Tác giả:{{ $term->user->full_name ?? 'Không rõ' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--/#Page header-->


        <section class="single-post">
        <div class="container">
            <div class="row">
            <!-- Cột Mục lục -->
            <aside class="col-md-3">
            <div class="content-cata-fixed">
                    <h5 class="post-ca fw-bold mb-3">Mục lục</h5>
                    <div class="post-aa">
                        <ul id="tocList"></ul>
                    </div>
                </div>
            </aside>

            <!-- Cột Nội dung -->
            <article class="col-md-8 ms-md-4">
                <div class="post-content p-4 rounded bg-white shadow-sm"
                style="text-align: justify; line-height: 1.8; font-size: 1.9rem;">
                <div id="postContent">{!! $term->definition !!}</div>
                </div>

                <!-- Social Share -->
                <ul class="social-share">
                    <h4>Share this article</h4>
                    <li>
                        <a href="#" class="Facebook">
                            <i class="ion-social-facebook"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="Twitter">
                            <i class="ion-social-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="Linkedin">
                            <i class="ion-social-linkedin"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="Google Plus">
                            <i class="ion-social-googleplus"></i>
                        </a>
                    </li>
                    
                </ul>
            </article>
            </div>
            <div class="row">
            <div class="col-md-12">
                <div class="comments">
                    <div class="media">
                        <a href="" class="pull-left">
                            <img alt="" src="images/avater.jpg" class="media-object">
                        </a>
                        <div class="media-body">
                            <h4 class="media-heading">
                            Jonathon Andrew</h4>
                            <p class="text-muted">
                                12 July 2013, 10:20 PM
                            </p>
                            <p>
                                Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus. Etiam porta sem malesuada magna mollis euismod. Donec sed odio dui.
                            </p>
                            <a href="">Reply</a>
                            <hr>
                            <!-- Nested media object -->
                            <div class="media">
                                <a href="" class="pull-left">
                                    <img alt="" src="images/avater-1.jpg" class="media-object">
                                </a>
                                <div class="media-body">
                                    <h4 class="media-heading">
                                    Tom Cruse </h4>
                                    <p class="text-muted">
                                        12 July 2013, 10:20 PM
                                    </p>
                                    <p>
                                        Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus. Etiam porta sem malesuada magna mollis euismod. Donec sed odio dui.
                                    </p>
                                </div>
                            </div>
                            <!--end media-->
                            <hr>
                            <div class="media">
                                <a href="" class="pull-left">
                                    <img alt="" src="images/avater-1.jpg" class="media-object">
                                </a>
                                <div class="media-body">
                                    <h4 class="media-heading">
                                    Nicolus Carolus </h4>
                                    <p class="text-muted">
                                        12 July 2013, 10:20 PM
                                    </p>
                                    <p>
                                        Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus. Etiam porta sem malesuada magna mollis euismod. Donec sed odio dui.
                                    </p>
                                </div>
                            </div>
                            <!--end media-->
                        </div>
                    </div>
                    <div class="media">
                        <a href="" class="pull-left">
                            <img alt="" src="images/avater-2.jpg" class="media-object">
                        </a>
                        <div class="media-body">
                            <h4 class="media-heading">
                            Rob Martin</h4>
                            <p class="text-muted">
                                12 July 2013, 10:20 PM
                            </p>
                            <p>
                                Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus. Etiam porta sem malesuada magna mollis euismod. Donec sed odio dui.
                            </p>
                            <a href="">Reply</a>
                        </div>
                    </div>
                    <div class="media">
                        <a href="" class="pull-left">
                            <img alt="" src="images/avater-2.jpg" class="media-object">
                        </a>
                        <div class="media-body">
                            <h4 class="media-heading">
                            Mastarello </h4>
                            <p class="text-muted">
                                12 July 2013, 10:20 PM
                            </p>
                            <p>
                                Donec id elit non mi porta gravida at eget metus. Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus. Etiam porta sem malesuada magna mollis euismod. Donec sed odio dui.
                            </p>
                            <a href="">Reply</a>
                        </div>
                    </div>
                </div>
                <div class="post-comment">
                    <h3>Leave a Reply</h3>
                    <form role="form" class="form-horizontal">
                        <div class="form-group">
                            <div class="col-lg-6">
                                <input type="text" class="col-lg-12 form-control" placeholder="Name">
                            </div>
                            <div class="col-lg-6">
                                <input type="text" class="col-lg-12 form-control" placeholder="Email">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-lg-12">
                                <textarea class=" form-control" rows="8" placeholder="Message"></textarea>
                            </div>
                        </div>
                        <p>
                        </p>
                        <p>
                            <button class="btn btn-send" type="submit">Comment</button>
                        </p>
                        
                        <p></p>
                    </form>
                </div>
                
            </div>
        </div>
        </div>
        </section>

            <section id="call-to-action">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="block">
                                <h2 class="title wow fadeInDown" data-wow-delay=".3s" data-wow-duration="500ms">SO WHAT YOU THINK ?</h1>
                                <p class="wow fadeInDown" data-wow-delay=".5s" data-wow-duration="500ms">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nobis,<br>possimus commodi, fugiat magnam temporibus vero magni recusandae? Dolore, maxime praesentium.</p>
                                <a href="contact.html" class="btn btn-default btn-contact wow fadeInDown" data-wow-delay=".7s" data-wow-duration="500ms">Contact With Me</a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section>
            <script>
document.addEventListener('DOMContentLoaded', function () {
    const content = document.querySelector('#postContent');
    const tocList = document.querySelector('#tocList');
    if (!content || !tocList) return;

    tocList.innerHTML = '';
    const headings = content.querySelectorAll('h2, h3, h4');

    const listStack = [tocList];
    let prevLevel = 2;

    headings.forEach((heading, index) => {
        if (!heading.id) heading.id = 'heading-' + index;

        const level = parseInt(heading.tagName.substring(1));
        const li = document.createElement('li');
        li.classList.add('toc-item', `toc-h${level}`);

        const toggle = document.createElement('span');
        toggle.classList.add('toc-toggle');
        toggle.textContent = '›'; // dùng dấu › thay vì >
        toggle.style.display = 'none';

        const a = document.createElement('a');
        a.href = '#' + heading.id;
        a.textContent = heading.textContent;

        const label = document.createElement('span');
        label.classList.add('toc-label');
        label.appendChild(a);

        li.appendChild(toggle);
        li.appendChild(label);

        if (level > prevLevel) {
            const newUl = document.createElement('ul');
            newUl.classList.add('toc-sublist');
            listStack[listStack.length - 1].lastElementChild.appendChild(newUl);

            const parentLi = listStack[listStack.length - 1].lastElementChild;
            const parentToggle = parentLi.querySelector('.toc-toggle');
            parentToggle.style.display = 'inline-block';

            listStack.push(newUl);
        } else if (level < prevLevel) {
            while (listStack.length > 1 && listStack.length >= level - 1) {
                listStack.pop();
            }
        }

        listStack[listStack.length - 1].appendChild(li);
        prevLevel = level;
    });

    tocList.addEventListener('click', function (e) {
        if (e.target.classList.contains('toc-toggle')) {
            const parent = e.target.closest('li');
            const sublist = parent.querySelector('.toc-sublist');
            if (sublist) {
                sublist.classList.toggle('collapsed');
                e.target.classList.toggle('collapsed');
            }
        }
    });
});
</script>

<style>
/* --- Tổng thể --- */
#tocList {
  list-style: none;
  padding-left: 0;
  margin: 0;
  font-size: 1.7rem;
  color: #444;
}

#tocList li {
  margin-bottom: 8px;
  line-height: 1.6;
  position: relative;
  transition: all 0.2s ease-in-out;
}

/* --- Liên kết --- */
#tocList a {
  text-decoration: none;
  color: #333;
  transition: color 0.2s ease, padding-left 0.2s ease;
  display: inline-block;
}

#tocList a:hover {
  color: #007bff;
  padding-left: 3px;
}

/* --- Toggle (dấu >) --- */
.toc-toggle {
  cursor: pointer;
  display: inline-block;
  margin-right: 8px;
  color: #999;
  transition: transform 0.25s ease, color 0.2s;
  user-select: none;
  font-size: 2.2rem; /* tăng lên từ 1.8rem → 2.2rem */
  font-weight: 500;  /* làm mũi tên dày hơn */
}

.toc-toggle:hover {
  color: #007bff;
}

.toc-toggle.collapsed {
  transform: rotate(90deg);
}

/* --- Danh sách con --- */
.toc-sublist {
  list-style: none;
  padding-left: 20px;
  margin-top: 6px;
  border-left: 2px solid #eee;
  transition: all 0.3s ease-in-out;
}

.toc-sublist.collapsed {
  display: none;
}

/* --- Phân cấp H2 / H3 / H4 --- */
.toc-h2 > .toc-label a {
  font-size: 2rem;
  color: #333;
  font-weight: 400;
}

.toc-h3 > .toc-label a {
  font-size: 2rem;
  color: #555;
  font-weight: 400;
}

.toc-h4 > .toc-label a {
  font-size: 2rem;
  color: #666;
  font-weight: 400;
  padding-left: 6px;
}

/* --- Hiệu ứng hover cho toàn li --- */
#tocList li:hover {
  background-color: #f9f9f9;
  border-radius: 6px;
  padding-left: 4px;
}

/* --- Tiêu đề “Mục lục” --- */
.post-ca {
  font-size: 2.2rem !important;
  color: #222;
  font-weight: 600;
  border-bottom: 2px solid #e0e0e0;
  padding-bottom: 8px;
  margin-bottom: 10px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
.toc-toggle {
  transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}
/* === Nút Lên Đầu Trang === */
#backToTop {
  position: fixed;
  bottom: 40px;
  right: 30px;
  width: 50px;
  height: 50px;
  background: #007bff;
  color: #fff;
  font-size: 2.4rem;
  border: none;
  border-radius: 50%;
  cursor: pointer;
  opacity: 0;
  visibility: hidden;
  transition: all 0.4s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  z-index: 1000;
}

#backToTop:hover {
  background: #0056b3;
  transform: translateY(-3px);
}

/* Hiện nút khi cuộn xuống */
#backToTop.show {
  opacity: 1;
  visibility: visible;
}


</style>
<!-- Nút quay về đầu trang -->
<button id="backToTop" title="Lên đầu trang">↑</button>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const btn = document.getElementById('backToTop');
  
  window.addEventListener('scroll', function () {
    if (window.scrollY > 400) {
      btn.classList.add('show');
    } else {
      btn.classList.remove('show');
    }
  });

  btn.addEventListener('click', function () {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
});
document.addEventListener('DOMContentLoaded', function() {
    // Tạo tooltip chung
    const tooltip = document.createElement('div');
    tooltip.style.cssText = `
        position: absolute;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 10px 14px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        font-size: 14px;
        line-height: 1.4;
        display: none;
        z-index: 9999;
        max-width: 320px;
    `;
    document.body.appendChild(tooltip);

    let hideTimeout = null;

    // Event delegation: bắt tất cả link hiện tại và tương lai
    document.body.addEventListener('mouseenter', async function(e) {
        const link = e.target.closest('.term-link');
        if (!link) return;

        clearTimeout(hideTimeout);

        const id = link.dataset.termId;
        if (!id) return;

        tooltip.innerHTML = '<em>Đang tải...</em>';
        tooltip.style.display = 'block';

        // Vị trí tooltip
        const rect = link.getBoundingClientRect();
        tooltip.style.top = (rect.bottom + window.scrollY + 6) + 'px';
        tooltip.style.left = (rect.left + window.scrollX) + 'px';

        try {
            const res = await fetch(`/term/preview/${id}`, { cache: 'no-store' });
            if (!res.ok) throw new Error('Không tải được dữ liệu');

            const data = await res.json();
            tooltip.innerHTML = `
                <strong>${data.term || 'Không rõ'}</strong><br>
                <small>Tác giả: ${data.author || 'Không rõ'}</small><br>
                <div style="margin-top:4px;">${data.definition || '<em>Chưa có nội dung</em>'}</div>
            `;
        } catch (err) {
            console.error(err);
            tooltip.innerHTML = '<em>Lỗi tải dữ liệu</em>';
        }
    }, true);

    document.body.addEventListener('mouseleave', function(e) {
        const link = e.target.closest('.term-link');
        if (!link) return;
        hideTimeout = setTimeout(() => tooltip.style.display = 'none', 200);
    }, true);

    // Tooltip theo con trỏ chuột
    document.addEventListener('mousemove', e => {
        if (tooltip.style.display === 'block') {
            const mouseX = e.pageX + 10;
            const mouseY = e.pageY + 10;
            tooltip.style.left = mouseX + 'px';
            tooltip.style.top = mouseY + 'px';
        }
    });
});
</script>



