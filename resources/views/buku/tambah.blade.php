<style>
    :root {
        --primary: #10b981; /* Hijau Emerald untuk kesan "Tambah/Baru" */
        --secondary: #059669;
        --bg: #f3f4f6;
        --text: #1f2937;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg);
        display: flex;
        justify-content: center;
        padding: 50px 20px;
        margin: 0;
    }

    .form-card {
        background: white;
        width: 100%;
        max-width: 600px;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .form-card h2 {
        margin: 0 0 10px 0;
        color: var(--primary);
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card p {
        color: #6b7280;
        margin-bottom: 30px;
        font-size: 0.9rem;
    }

    /* Grid System */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .full-width {
        grid-column: span 2;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 8px;
        color: #4b5563;
    }

    input {
        padding: 12px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        outline: none;
        transition: 0.3s;
    }

    input:focus {
        border-color: var(--primary);
        background-color: #f0fdf4;
    }

    input[type="file"] {
        background: #f9fafb;
        border: 2px dashed #d1d5db;
        padding: 20px;
        text-align: center;
    }

    button {
        width: 100%;
        margin-top: 30px;
        background: var(--primary);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.4);
    }

    button:hover {
        background: var(--secondary);
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.4);
    }

    @media (max-width: 480px) {
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
    }
</style>

<div class="form-card">
    <h2>✨ Tambah Koleksi Baru</h2>
    <p>Silakan isi detail buku di bawah ini untuk menambah koleksi perpustakaan.</p>

    <form action="/buku/store" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Judul Lengkap</label>
                <input name="Judul" placeholder="Contoh: Laskar Pelangi" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input name="Penulis" placeholder="Nama Penulis" required>
            </div>
            <div class="form-group">
                <label>Penerbit</label>
                <input name="Penerbit" placeholder="Nama Penerbit" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="TahunTerbit" placeholder="YYYY" required>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="Stok" placeholder="0" required>
            </div>

            <div class="form-group full-width">
                <label>Cover Buku (Gambar)</label>
                <input type="file" name="Foto" required>
            </div>
        </div>

        <button type="submit">🚀 Simpan ke Perpustakaan</button>
    </form>
</div>