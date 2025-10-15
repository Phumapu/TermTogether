<script>
    // Laravel render sẵn mẫu URL
    window.termShowRoute = "{{ route('show.term', ['id' => 'TERM_ID_PLACEHOLDER']) }}";
</script>
@extends('layouts._app_content')

@section('title', 'Soạn thuật ngữ mới')

@section('content')
<section class="global-page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="block">
                            <h2>Edit thuật ngữ</h2>
                            <h4>Edit thuật ngữ cho từ điển: <strong>{{ $dictionary['name'] ?? 'Chưa chọn từ điển' }}</strong></h4>
                            <ol class="breadcrumb">
                                <li>
                                    <a href="{{ route('author.dictionary.terms', ['id' => $dictionary->id]) }}">
                                        <i class="ion-ios-home"></i>
                                        {{ $dictionary['name'] ?? 'Chưa chọn từ điển' }}
                                    </a>
                                </li>
                                <li class="active">Edit Term</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<section>
<div class="container" style="margin:auto;padding-top:40px;">
    <div style="display:flex;align-items:flex-start;width:1280px;max-width:95vw;margin-left:-100px;">
    <div style="width:700px;min-width:300px;background:#f0fcff;border:2px solid #00C4D8;border-radius:18px;padding:36px 28px 36px 18px;margin-bottom:16px;box-shadow:0 6px 24px rgba(0,196,216,0.18), 0 2px 8px rgba(0,0,0,0.08);margin-left:auto;margin-right:auto;">
            <h4 style="font-size:19px;font-weight:700;margin-bottom:16px;color:#00C4D8;display:flex;align-items:center;"><i class="bi bi-list-ul" style="margin-right:8px;font-size:22px;color:#00C4D8;"></i> Mục lục</h4>
            <ul id="tocList" style="list-style:none;padding-left:0;margin-bottom:0;"></ul>
    </div>
    <div style="width:1900px;max-width:100%;margin-left:20px;">
        <div class="card" style="border-radius:14px;box-shadow:0 8px 32px rgba(0,196,216,0.14), 0 1.5px 6px rgba(0,0,0,0.08);margin-bottom:32px;">
          <div class="card-body" style="padding:32px;">
              @if(isset($term) && isset($term->id))
                  <form method="POST" id="termForm" action="{{ route('terms.update', ['term' => $term->id]) }}">
                      @csrf
                      @method('PUT')
                      <input type="hidden" name="dictionary_id" value="{{ $term->dictionary_id }}">
                    @else
                        <form method="POST" id="termForm" action="{{ route('terms.store') }}">
                            @csrf
                            @if(isset($dictionary['id']))
                                <input type="hidden" name="dictionary_id" value="{{ $dictionary['id'] }}">
                            @endif
                    @endif
                  <div class="mb-4">
                      <label for="term" class="form-label" style="font-weight:600;font-size:1.5rem;">Tên thuật ngữ <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="term" name="term" placeholder="Nhập tên thuật ngữ..." 
                        required 
                        oninvalid="this.setCustomValidity('Vui lòng nhập tên thuật ngữ')" 
                        oninput="this.setCustomValidity('')" 
                        style="height:44px;font-size:1.2rem;border-radius:8px;" value="{{ old('term', $term->term ?? '') }}">
                  </div>
                  <div class="mb-4" style="margin-top:20px;">
                      <label for="definition" class="form-label" style="font-weight:600;font-size:1.5rem;">Nội dung <span class="text-danger">*</span></label>
                      <textarea class="form-control" id="definition" name="definition" rows="10" placeholder="Nhập nội dung định nghĩa..." required style="font-size:1rem;border-radius:8px;">{{ old('definition', $term->definition ?? '') }}</textarea>
                  </div>
                  <div class="d-flex gap-2 justify-content-end">
                      <button type="submit" class="btn btn-primary" style="background:#00C4D8;font-weight:600;border-radius:2px;min-width:140px;height:44px;margin-top:20px;">
                          <i class="bi bi-save2" style="margin-right:8px;font-size:18px;"></i> {{ isset($term) ? 'Cập nhật' : 'Lưu thuật ngữ' }}
                      </button>
                      <a href="{{ route('author.dictionary.terms', ['id' => $dictionary->id]) }}" class="btn btn-outline-secondary" style="border-radius:8px;min-width:120px;height:44px;">
                          <i class="bi bi-arrow-left" style="margin-right:8px;font-size:18px;margin-top:20px;"></i> Quay lại
                      </a>
                  </div>
              </form>
          </div>
        </div>
      </div>
    </div>
</div>
</section>
<script src="/ckeditor/ckeditor.js"></script>
<script>
if (window.CKEDITOR) {
    CKEDITOR.replace('definition', {
        extraAllowedContent: 'a[!href,class,data-term-id,data-author,title];',
        language: 'vi',
        height: 500,
        width:1000,
        extraPlugins: 'termlink,citation'
    });
}
    document.getElementById('termForm').addEventListener('submit', function(e) {
    var content = CKEDITOR.instances.definition.getData().trim();
    var temp = content.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, '').trim();

    if (temp === '') {
        e.preventDefault();
        alert('Vui lòng nhập nội dung thuật ngữ');
    }
    });
function updateTOC(html) {
    const tocList = document.getElementById("tocList");
    tocList.innerHTML = "";
    const container = document.createElement("div");
    container.innerHTML = html;
    const headings = container.querySelectorAll("h1, h2, h3");
    headings.forEach((heading, index) => {
        if (!heading.id) {
            heading.id = "heading-" + index;
        }
        const li = document.createElement("li");
        li.style.marginLeft = (heading.tagName === "H2" ? "16px" : (heading.tagName === "H3" ? "32px" : "0"));
        li.style.marginBottom = "8px";
        li.style.transition = "background 0.2s";
        li.style.borderRadius = "6px";
        li.style.padding = "4px 8px";
        li.style.display = "flex";
        li.style.alignItems = "center";
        const icon = document.createElement("i");
        icon.className = "bi bi-dot";
        icon.style.color = "#00C4D8";
        icon.style.fontSize = "18px";
        icon.style.marginRight = "6px";
        li.appendChild(icon);
        const a = document.createElement("a");
        a.href = "#" + heading.id;
        a.textContent = heading.textContent;
        a.style.textDecoration = "none";
        a.style.color = "#00C4D8";
        a.style.fontWeight = "500";
        a.style.fontSize = "15px";
        a.onmouseover = function() { a.style.color = "#00C4D8"; li.style.background = "#e0f7fa"; };
        a.onmouseout = function() { a.style.color = "#00C4D8"; li.style.background = "none"; };
        a.onclick = (e) => {
            e.preventDefault();
            const target = document.getElementById(heading.id);
            if (target) target.scrollIntoView({behavior: "smooth"});
        };
        li.appendChild(a);
        tocList.appendChild(li);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Nếu dùng CKEditor thì lấy nội dung HTML từ editor
    if (window.CKEDITOR && CKEDITOR.instances.definition) {
        updateTOC(CKEDITOR.instances.definition.getData());
        CKEDITOR.instances.definition.on('change', function() {
            updateTOC(CKEDITOR.instances.definition.getData());
        });
    } else {
        // Nếu không dùng CKEditor thì lấy từ textarea
        var def = document.getElementById('definition');
        if (def) {
            def.addEventListener('input', function() {
                updateTOC(def.value);
            });
            updateTOC(def.value);
        }
    }
});
</script>


<script>
function updateTOC(html) {
    const tocList = document.getElementById("tocList");
    tocList.innerHTML = "";
    const container = document.createElement("div");
    container.innerHTML = html;
    const headings = container.querySelectorAll("h1, h2, h3");
    headings.forEach((heading, index) => {
        if (!heading.id) {
            heading.id = "heading-" + index;
        }
        const li = document.createElement("li");
        li.style.marginLeft = (heading.tagName === "H2" ? "10px" : (heading.tagName === "H3" ? "20px" : "0"));
        const a = document.createElement("a");
        a.href = "#" + heading.id;
        a.textContent = heading.textContent;
        a.style.textDecoration = "none";
        a.style.color = "#00C4D8";
        a.onclick = (e) => {
            e.preventDefault();
            const target = document.getElementById(heading.id);
            if (target) target.scrollIntoView({behavior: "smooth"});
        };
        li.appendChild(a);
        tocList.appendChild(li);
    });
}
document.addEventListener('DOMContentLoaded', function() {
    updateTOC(document.getElementById('content').innerHTML);
});
</script>
@endsection
