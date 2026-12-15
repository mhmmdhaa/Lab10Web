const API_URL = '/lab10_php_oop/api/artikel.php';

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    if (!container) return;
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (!result.data || result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.style.border = '1px solid #ccc';
            item.style.padding = '12px';
            item.style.marginBottom = '10px';
            item.style.borderRadius = '6px';

            const judul = document.createElement('h4');
            judul.style.margin = '0 0 4px 0';
            judul.textContent = artikel.judul;

            const meta = document.createElement('small');
            meta.style.display = 'block';
            meta.style.color = '#555';
            meta.style.marginBottom = '8px';
            meta.textContent = `Kategori: ${artikel.kategori || '-'} | Status: ${artikel.status || '-'} | Tag: ${artikel.tag || '-'}`;

            const isi = document.createElement('p');
            isi.style.margin = '0 0 10px 0';
            isi.textContent = artikel.isi;

            const btnEdit = document.createElement('button');
            btnEdit.type = 'button';
            btnEdit.textContent = 'Edit';
            btnEdit.style.marginRight = '6px';
            btnEdit.addEventListener('click', () => {
                document.getElementById('artikel-id').value = artikel.id;
                document.getElementById('judul').value = artikel.judul;
                document.getElementById('kategori').value = artikel.kategori || '';
                document.getElementById('status').value = artikel.status || 'Publish';
                document.getElementById('tag').value = artikel.tag || '';
                document.getElementById('isi').value = artikel.isi;
                document.getElementById('btn-submit').textContent = 'Update Artikel';
                document.getElementById('btn-batal').style.display = 'inline-block';
                document.getElementById('pesan-api').textContent = `Mode edit ID #${artikel.id}`;
            });

            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.textContent = 'Hapus';
            btnHapus.addEventListener('click', () => hapusArtikel(artikel.id));

            item.append(judul, meta, isi, btnEdit, btnHapus);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

async function hapusArtikel(id) {
    if (!confirm('Yakin ingin menghapus artikel ini?')) return;

    const pesan = document.getElementById('pesan-api');
    pesan.textContent = 'Menghapus artikel...';

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: 'DELETE'
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        pesan.textContent = result.message;
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
}

function resetFormMode() {
    document.getElementById('form-artikel').reset();
    document.getElementById('artikel-id').value = '';
    document.getElementById('btn-submit').textContent = 'Simpan Artikel';
    document.getElementById('btn-batal').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    const btnBatal = document.getElementById('btn-batal');

    btnBatal.addEventListener('click', () => {
        resetFormMode();
        document.getElementById('pesan-api').textContent = '';
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const id = document.getElementById('artikel-id').value.trim();
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            kategori: document.getElementById('kategori').value.trim(),
            status: document.getElementById('status').value,
            tag: document.getElementById('tag').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };

        const pesan = document.getElementById('pesan-api');
        pesan.textContent = 'Mengirim data...';

        const url = id ? `${API_URL}?id=${encodeURIComponent(id)}` : API_URL;
        const method = id ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            pesan.textContent = result.message;
            resetFormMode();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });
});