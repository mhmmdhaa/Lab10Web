<label for="keyword">Cari artikel</label>
<input
    type="search"
    id="keyword"
    placeholder="Ketik judul artikel..."
    autocomplete="off"
>
<p id="status" aria-live="polite">Memuat data...</p>

<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah" class="btn">+ Tambah Artikel</a>

<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Isi Artikel</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="article-list"></tbody>
</table>

<nav id="pagination" aria-label="Navigasi halaman"></nav>

<script src="/lab10_php_oop/module/artikel/artikel-list.js" defer></script>
