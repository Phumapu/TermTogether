// Plugin CKEditor: TermLink
CKEDITOR.plugins.add('termlink', {
    init: function(editor) {

        // Thêm command
        editor.addCommand('termlink', {
            exec: function(editor) {
                openTermLinkDialog(editor);
            }
        });

        // Thêm nút vào toolbar
        editor.ui.addButton('TermLink', {
            label: 'Liên kết thuật ngữ',
            command: 'termlink',
            icon: CKEDITOR.getUrl('plugins/link/images/anchor.png')
        });
    }
});

// Escape HTML an toàn
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;')
              .replace(/</g, '&lt;')
              .replace(/>/g, '&gt;')
              .replace(/"/g, '&quot;')
              .replace(/'/g, '&#039;');
}

// Dialog chọn thuật ngữ
function openTermLinkDialog(editor) {
    // Overlay
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.5); display:flex;
        align-items:center; justify-content:center; z-index:10000;
    `;

    // Hộp dialog
    const box = document.createElement('div');
    box.style.cssText = `
        background:#fff; padding:20px; border-radius:4px;
        width:800px; max-height:90vh; overflow-y:auto;
        box-shadow:0 8px 20px rgba(0,0,0,0.3);
        font-family:"Segoe UI",sans-serif; font-size:14px;
    `;
    box.innerHTML = `
        <h3 style="margin-bottom:16px;">🔗 Chọn thuật ngữ</h3>

        <div style="margin-bottom:12px;">
            <input type="text" id="termSearch" placeholder="Tìm thuật ngữ..." 
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:2px;">
        </div>
        <div style="margin-bottom:12px;">
            <input type="text" id="authorSearch" placeholder="Tìm tác giả..." 
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:2px;">
        </div>

        <div id="termList" style="max-height:350px; overflow-y:auto; border:1px solid #ccc; padding:8px; border-radius:2px;">
            <div style="text-align:center; color:#666;">Đang tải...</div>
        </div>

        <div style="text-align:right; margin-top:12px;">
            <button id="cancelBtn" style="margin-right:8px; padding:6px 14px;">Hủy</button>
            <button id="insertBtn" style="padding:6px 14px; background:#007bff; color:#fff; border:none; border-radius:2px;">Chèn liên kết</button>
        </div>
    `;
    overlay.appendChild(box);
    document.body.appendChild(overlay);

    let selectedTerm = null;
    let allTerms = [];

    // Đóng dialog
    document.getElementById('cancelBtn').onclick = () => {
        document.body.removeChild(overlay);
    };

    // Chèn link vào editor
    document.getElementById('insertBtn').onclick = () => {
        if (!selectedTerm) {
            alert('Vui lòng chọn một thuật ngữ!');
            return;
        }

        const href = `/terms/show/${selectedTerm.id}`;
        const temp = document.createElement('div');
        temp.innerHTML = selectedTerm.definition || '';
        let shortDef = (temp.textContent || temp.innerText || '').substring(0, 100) + '...';

        const linkHtml = `<a href="${href}" class="term-link" 
            data-term-id="${selectedTerm.id}" 
            data-author="${escapeHtml(selectedTerm.author_name)}" 
            title="${escapeHtml(shortDef)}">
            ${escapeHtml(selectedTerm.term)}
        </a>`;

        editor.insertHtml(linkHtml);
        document.body.removeChild(overlay);
    };

    // Load dữ liệu thuật ngữ từ API
    fetch('/api/terms', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            allTerms = Array.isArray(data) ? data : (data && data.data ? data.data : []);
            renderTermList(allTerms);
        })
        .catch(err => {
            document.getElementById('termList').innerHTML = `<div style="color:red;">Lỗi tải dữ liệu</div>`;
            console.error(err);
        });

    // Render danh sách thuật ngữ
    function renderTermList(terms) {
        const list = document.getElementById('termList');
        if (!terms.length) {
            list.innerHTML = `<div style="text-align:center; color:#666;">Không có thuật ngữ nào</div>`;
            return;
        }

        list.innerHTML = terms.map(t => `
            <div class="term-item" data-id="${t.id}" 
                style="padding:6px; border-bottom:1px solid #ddd; cursor:pointer;">
                <div style="font-weight:bold; color:#007cba;">${escapeHtml(t.term)}</div>
                <div style="font-size:12px; color:#555;">${escapeHtml(t.definition || '').substring(0, 80)}...</div>
                <div style="font-size:11px; color:#999;">Tác giả: ${escapeHtml(t.author_name || '')}</div>
            </div>
        `).join('');

        // Click chọn thuật ngữ
        list.querySelectorAll('.term-item').forEach(item => {
            item.onclick = () => {
                list.querySelectorAll('.term-item').forEach(i => {
                    i.style.background = '#fff';
                });
                item.style.background = '#e3f2fd';
                const id = item.dataset.id;
                selectedTerm = allTerms.find(t => t.id == id);
            };
        });
    }

    // Filter theo term + author
    const termInput = document.getElementById('termSearch');
    const authorInput = document.getElementById('authorSearch');
    function applyFilter() {
        const termText = termInput.value.toLowerCase();
        const authorText = authorInput.value.toLowerCase();
        const filtered = allTerms.filter(t =>
            (!termText || t.term.toLowerCase().includes(termText)) &&
            (!authorText || (t.author_name && t.author_name.toLowerCase().includes(authorText)))
        );
        renderTermList(filtered);
    }
    termInput.oninput = applyFilter;
    authorInput.oninput = applyFilter;
}

