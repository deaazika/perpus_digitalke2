<style>
    :root {
        --primary: #4f46e5;
        --danger: #ef4444;
        --warning: #f59e0b;
        --success: #10b981;
        --bg-table: #ffffff;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f1f5f9;
        padding: 40px;
        margin: 0;
    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
        background: var(--bg-table);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    h2 { margin: 0; color: #1e293b; }

    /* Tombol Tambah */
    .btn-tambah {
        background: var(--primary);
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-tambah:hover { opacity: 0.9; transform: translateY(-2px); }

    /* Styling Tabel */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        overflow: hidden;
        border-radius: 8px;
    }

    th {
        background-color: #f8fafc;
        color: #64748b;
        text-align: left;
        padding: 15px;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #edf2f7;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #edf2f7;
        color: #334155;
        vertical-align: middle;
    }

    tr:hover { background-color: #f1f5f9; }

    .book-img {
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* Badge Tombol Aksi */
    .action-links {
        display: flex;
        gap: 8px;
    }

    .action-links a {
        text-decoration: none;
        font-size: 0.85rem;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-detail { background: #e0e7ff; color: var(--primary); }
    .btn-edit { background: #fef3c7; color: var(--warning); }
    .btn-hapus { background: #fee2e2; color: var(--danger); }

    .btn-detail:hover { background: var(--primary); color: white; }
    .btn-edit:hover { background: var(--warning); color: white; }
    .btn-hapus:hover { background: var(--danger); color: white; }
</style>

<div class="container">
    <div class="header-flex">
        <h2>📚 Data Koleksi Buku</h2>
        <a href="/buku/tambah" class="btn-tambah">+ Tambah Buku</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Cover</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $b)
            <tr>
                <td style="font-weight: 600;">{{ $b->Judul }}</td>
                <td>
                    <img src="/foto/{{ $b->Foto }}" width="60" height="80" class="book-img">
                </td>
                <td>
                    <div class="action-links" style="justify-content: center;">
                        <a href="/buku/detail/{{ $b->BukuID }}" class="btn-detail">Detail</a>
                        <a href="/buku/edit/{{ $b->BukuID }}" class="btn-edit">Edit</a>
                        <a href="/buku/hapus/{{ $b->BukuID }}" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>