<h2>Integrasi REST API &amp; Fetch/AJAX (Artikel)</h2>

<form id="form-artikel" style="margin-bottom: 1.5rem;">
    <input type="hidden" id="artikel-id" value="">

    <div style="margin-bottom: 0.75rem;">
        <label for="judul"><strong>Judul</strong></label><br>
        <input type="text" id="judul" required style="width: 100%; max-width: 480px; padding: 6px;">
    </div>

    <div style="margin-bottom: 0.75rem;">
        <label for="kategori"><strong>Kategori</strong></label><br>
        <input type="text" id="kategori" value="Teknologi" required style="width: 100%; max-width: 480px; padding: 6px;">
    </div>

    <div style="margin-bottom: 0.75rem;">
        <label for="status"><strong>Status</strong></label><br>
        <select id="status" style="width: 100%; max-width: 480px; padding: 6px;">
            <option value="Published">Published</option>
            <option value="Draft">Draft</option>
        </select>
    </div>

    <div style="margin-bottom: 0.75rem;">
        <label for="tag"><strong>Tag</strong></label><br>
        <input type="text" id="tag" value="REST API" style="width: 100%; max-width: 480px; padding: 6px;">
    </div>

    <div style="margin-bottom: 0.75rem;">
        <label for="isi"><strong>Isi Artikel</strong></label><br>
        <textarea id="isi" rows="4" required style="width: 100%; max-width: 480px; padding: 6px;"></textarea>
    </div>

    <button type="submit" id="btn-submit">Simpan Artikel</button>
    <button type="button" id="btn-batal" style="display: none;">Batal Edit</button>
</form>

<p id="pesan-api" aria-live="polite" style="font-weight: bold;"></p>

<hr>

<h3>Daftar Artikel dari API</h3>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>