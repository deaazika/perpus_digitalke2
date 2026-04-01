<style>
    :root {
        --primary: #4f46e5;
        --secondary: #6366f1;
        --bg: #f8fafc;
        --text: #1e293b;
    }

    body {
        font-family: 'Inter', system-ui, sans-serif;
        background-color: var(--bg);
        color: var(--text);
        display: flex;
        justify-content: center;
        padding: 40px 20px;
    }

    .edit-card {
        background: white;
        width: 100%;
        max-width: 600px;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .edit-card h2 {
        margin-top: 0;
        font-size: 1.5rem;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 15px;
        margin-bottom: 25px;
        color: var(--primary);
    }

    /* Grid Layout untuk Input */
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
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #64748b;
    }

    input {
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Styling khusus input file */
    input[type="file"] {
        padding: 8px;
        background: #f8fafc;
        cursor: pointer;
    }

    button {
        width: 100%;
        margin-top: 30px;
        background: var(--primary);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background: var(--secondary);
    }

    @media (max-width: 480px) {
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
    }
</style>

<div class="edit-card">
    <h2>📝 Edit Data Buku</h2>

    <form action="/buku/update/{{ $buku->BukuID }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Judul Buku</label>
                <input name="Judul" value="{{ $buku->Judul }}" placeholder="Masukkan Judul" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input name="Penulis" value="{{ $buku->Penulis }}" placeholder="Nama Penulis" required>
            </div>
            <div class="form-group">
                <label>Penerbit</label>
                <input name="Penerbit" value="{{ $buku->Penerbit }}" placeholder="Nama Penerbit" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="TahunTerbit" value="{{ $buku->TahunTerbit }}" required>
            </div>
            <div class="form-group">
                <label>Stok Buku</label>
                <input type="number" name="Stok" value="{{ $buku->Stok }}" required>
            </div>

            <div class="form-group full-width">
                <label>Update Foto Sampul (Kosongkan jika tidak diubah)</label>
                <input type="file" name="Foto">
                <small style="color: #94a3b8; margin-top: 5px;">Format: JPG, PNG, atau JPEG</small>
            </div>
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>
</div>