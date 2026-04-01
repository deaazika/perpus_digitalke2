<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');

    :root {
        --gradient-aqua: linear-gradient(135deg, #7fffd4 0%, #78b5cf 50%, #4b74c0 100%);
        --soft-aqua: #a9dace;
        --dark-aqua: #0d9488;
        --logout-red: #ff4757;
        --card-white: #ffffff;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #82c1b2;
        margin: 0;
        padding: 0;
        color: #2d3436;
    }

    /* Header Navigasi */
    .nav-header {
        background: var(--gradient-aqua);
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0, 206, 209, 0.2);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .nav-header h1 {
        margin: 0;
        font-size: 1.6rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nav-group {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .btn-logout {
        text-decoration: none;
        background: var(--logout-red);
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 0.85rem;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-logout:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(255, 71, 87, 0.3);
    }

    /* Main Content */
    .main-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .data-card {
        background: var(--card-white);
        border-radius: 30px;
        padding: 35px;
        box-shadow: 0 20px 50px rgba(0, 139, 139, 0.05);
        border: 1px solid #ccfbf1;
    }

    h2 {
        color: var(--dark-aqua);
        font-weight: 800;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Tabel Estetik */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 15px;
    }

    th {
        padding: 10px 15px;
        text-align: left;
        color: #5fadaa;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    td {
        background: #f0fdfa;
        padding: 20px;
        border: none;
        transition: 0.3s;
        font-size: 0.9rem;
    }

    td:first-child { border-radius: 20px 0 0 20px; }
    td:last-child { border-radius: 0 20px 20px 0; }

    tr:hover td {
        background: #ccfbf1;
    }

    /* Styling Rating & Chat */
    .rating-badge {
        background: #fef3c7;
        color: #d97706;
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 800;
    }

    .ulasan-text {
        color: #4b5563;
        font-style: italic;
        max-width: 250px;
    }

    .balasan-admin {
        font-size: 0.85rem;
        color: #0d9488;
        background: white;
        padding: 8px;
        border-radius: 10px;
        margin-bottom: 10px;
        border-left: 3px solid var(--dark-aqua);
    }

    /* Form Balas */
    .form-reply {
        display: flex;
        gap: 8px;
    }

    .form-reply input {
        border: 1px solid #ccfbf1;
        padding: 8px 12px;
        border-radius: 10px;
        outline: none;
        width: 100%;
        font-size: 0.85rem;
    }

    .form-reply button {
        background: var(--dark-aqua);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        transition: 0.2s;
    }

    .form-reply button:hover {
        background: #0f766e;
    }

    /* Tombol Kembali */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: var(--dark-aqua);
        font-weight: 700;
        margin-top: 20px;
        transition: 0.3s;
    }

    .btn-back:hover {
        transform: translateX(-5px);
    }
</style>

<div class="nav-header">
    <h1>🌊 Lib-Inside Admin</h1>
    <div class="nav-group">
        <a href="/logout" class="btn-logout">🚪 Logout</a>
    </div>
</div>

<div class="main-container">
    <div class="data-card">
        <h2>💬 Manajemen Ulasan Buku</h2>

        <table>
            <thead>
                <tr>
                    <th>User & Buku</th>
                    <th>Ulasan</th>
                    <th>Rating</th>
                    <th>Status Balasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ulasan as $u)
                <tr>
                    <td>
                        <strong style="color: #134e4a;">👤 {{ $u->NamaLengkap }}</strong><br>
                        <small style="color: #0d9488;">📖 {{ $u->Judul }}</small>
                    </td>
                    <td class="ulasan-text">"{{ $u->Ulasan }}"</td>
                    <td>
                        <span class="rating-badge">⭐ {{ $u->Rating }}</span>
                    </td>
                    <td>
                        @if($u->Balasan)
                            <div class="balasan-admin">
                                <strong>Admin:</strong> {{ $u->Balasan }}
                            </div>
                        @else
                            <span style="color: #94a3b8; font-size: 0.8rem;">⌛ Belum dibalas</span>
                        @endif
                    </td>
                    <td>
                        <form action="/admin/balas-ulasan/{{ $u->UlasanID }}" method="POST" class="form-reply">
                            @csrf
                            <input type="text" name="balasan" placeholder="Tulis balasan..." required>
                            <button type="submit">Kirim</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="/admin" class="btn-back">⬅️ Kembali ke Dashboard</a>
    </div>
</div>