CKEDITOR.plugins.add('citation', {
    init: function (editor) {
        editor._citationSources = [];

        // Khôi phục nguồn từ nội dung (khi load DB lên)
        editor.on('setData', function (evt) {
            const html = evt.data.dataValue || '';
            editor._citationSources = restoreCitationSources(html);
        });

        // Command chèn nguồn
        editor.addCommand('insertCitation', {
            exec: function (editor) {
                showCitationDialog(editor);
            }
        });

        // Toolbar button
        editor.ui.addButton('Citation', {
            label: 'Chèn trích dẫn',
            command: 'insertCitation',
            icon: 'https://cdn-icons-png.flaticon.com/512/1828/1828961.png'
        });
    }
});

function restoreCitationSources(html) {
    const container = document.createElement('div');
    container.innerHTML = html;
    const ol = container.querySelector('ol.references');
    if (!ol) return [];
    return Array.from(ol.querySelectorAll('li')).map(li => li.innerHTML.trim());
}

function showCitationDialog(editor) {
    const dialog = document.createElement('div');
    dialog.style.cssText = `
        position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.4); display:flex;
        justify-content:center; align-items:center; z-index:9999;
    `;
    const content = document.createElement('div');
    content.style.cssText = `
        background:#fff; padding:20px; border-radius:8px;
        width:400px; font-family:sans-serif;
    `;
    content.innerHTML = `
        <h3>Thêm tài liệu tham khảo</h3>
        <textarea id="citationSource" style="width:100%; height:80px;"></textarea>
        <div style="margin-top:10px; text-align:right;">
            <button id="cancelCitation">Hủy</button>
            <button id="addCitation">Chèn</button>
        </div>
    `;
    dialog.appendChild(content);
    document.body.appendChild(dialog);

    document.getElementById('cancelCitation').onclick = () => document.body.removeChild(dialog);
    document.getElementById('addCitation').onclick = () => {
        const source = document.getElementById('citationSource').value.trim();
        if (!source) {
            alert("Vui lòng nhập nguồn!");
            return;
        }
        insertCitation(editor, source);
        document.body.removeChild(dialog);
    };
}

function insertCitation(editor, source) {
    if (!editor._citationSources) editor._citationSources = [];
    editor._citationSources.push(source);
    const index = editor._citationSources.length;

    // Chèn số mũ vào vị trí con trỏ
    editor.insertHtml(`<sup id="cite-ref-${index}"><a href="#cite-note-${index}">[${index}]</a></sup>`);

    // Lấy document trong editor
    const doc = editor.document.$;

    // Kiểm tra xem đã có ol.references chưa
    let ol = doc.querySelector('ol.references');
    if (!ol) {
        // Nếu chưa có thì thêm hẳn block mới (chỉ 1 lần)
        const refsWrapper = doc.createElement('div');
        refsWrapper.innerHTML = `
            <h4>Tài liệu tham khảo</h4>
            <ol class="references"></ol>
        `;
        doc.body.appendChild(refsWrapper);
        ol = refsWrapper.querySelector('ol.references');
    }

    // Thêm mục li mới
    const li = doc.createElement('li');
    li.id = `cite-note-${index}`;
    li.innerHTML = source;
    ol.appendChild(li);
}
