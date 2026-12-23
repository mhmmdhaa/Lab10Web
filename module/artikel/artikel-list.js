const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const statusElement = document.getElementById('status');
const paginationContainer = document.getElementById('pagination');

let currentPage = 1;
let debounceTimer = null;
let activeController = null;
const apiUrl = '/lab10_php_oop/api/artikel-list.php';

async function loadArticles(page = 1) {
    currentPage = page;
    const keyword = keywordInput.value.trim();

    if (activeController) {
        activeController.abort();
    }
    activeController = new AbortController();

    statusElement.textContent = 'Memuat data...';

    const params = new URLSearchParams({
        q: keyword,
        page: String(currentPage),
    });

    try {
        const response = await fetch(`${apiUrl}?${params.toString()}`, {
            signal: activeController.signal,
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success || !Array.isArray(result.data) || !result.pagination) {
            throw new Error(result.message || 'Permintaan gagal');
        }

        currentPage = result.pagination.current_page;
        renderArticles(result.data);
        renderPagination(result.pagination);
        statusElement.textContent = `${result.pagination.total} data ditemukan.`;
    } catch (error) {
        if (error.name === 'AbortError') return;
        listContainer.textContent = 'Data gagal dimuat.';
        paginationContainer.replaceChildren();
        statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
        console.error(error);
    }
}

function renderArticles(items) {
    listContainer.replaceChildren();

    if (items.length === 0) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 7;
        cell.textContent = 'Data tidak ditemukan.';
        row.appendChild(cell);
        listContainer.appendChild(row);
        return;
    }

    const fragment = document.createDocumentFragment();
    const firstItem = (currentPage - 1) * 10 + 1;
    items.forEach((item, index) => {
        const row = document.createElement('tr');
        const number = document.createElement('td');
        const title = document.createElement('td');
        const category = document.createElement('td');
        const status = document.createElement('td');
        const tag = document.createElement('td');
        const content = document.createElement('td');
        const actions = document.createElement('td');

        number.textContent = String(firstItem + index);
        title.textContent = item.judul ?? '';
        category.textContent = item.kategori ?? '';
        status.textContent = item.status ?? '';
        tag.textContent = item.tag ?? '';
        content.textContent = item.isi ?? '';
        content.style.whiteSpace = 'pre-wrap';

        const editLink = document.createElement('a');
        editLink.href = `/lab10_php_oop/artikel/ubah?id=${encodeURIComponent(item.id)}`;
        editLink.className = 'btn btn-warn';
        editLink.textContent = 'Ubah';

        const deleteLink = document.createElement('a');
        deleteLink.href = `/lab10_php_oop/artikel/hapus?id=${encodeURIComponent(item.id)}`;
        deleteLink.className = 'btn btn-danger';
        deleteLink.textContent = 'Hapus';
        deleteLink.addEventListener('click', (event) => {
            if (!window.confirm('Yakin ingin menghapus artikel ini?')) {
                event.preventDefault();
            }
        });

        actions.style.whiteSpace = 'nowrap';
        actions.append(editLink, document.createTextNode(' '), deleteLink);
        row.append(number, title, category, status, tag, content, actions);
        fragment.appendChild(row);
    });

    listContainer.appendChild(fragment);
}

function renderPagination(info) {
    paginationContainer.replaceChildren();
    if (info.total_pages <= 1) return;

    const prev = document.createElement('button');
    prev.type = 'button';
    prev.textContent = 'Sebelumnya';
    prev.disabled = info.current_page <= 1;
    prev.addEventListener('click', () => loadArticles(info.current_page - 1));

    const label = document.createElement('span');
    label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;

    const next = document.createElement('button');
    next.type = 'button';
    next.textContent = 'Berikutnya';
    next.disabled = info.current_page >= info.total_pages;
    next.addEventListener('click', () => loadArticles(info.current_page + 1));

    paginationContainer.append(prev, label, next);
}

keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        loadArticles(1);
    }, 350);
});

loadArticles(1);