<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');

    :root {
        /* Warna sesuai request user */
        --gradient-aqua: linear-gradient(135deg, #7fffd4 0%, #78b5cf 50%, #4b74c0 100%);
        --soft-aqua: #a9dace;
        --dark-aqua: #0d9488;
        --logout-red: #ff4757;
        --card-white: #ffffff;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #92c5b9; /* Biru telur asin solid sesuai request */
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
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
        text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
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
        box-shadow: 0 4px 15px rgba(255, 71, 87, 0.2);
    }

    .btn-logout:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(255, 71, 87, 0.3);
    }

    /* Main Content */
    .main-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .data-card {
        background: var(--card-white);
        border-radius: 30px;
        padding: 35px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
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
        border-spacing: 0 12px;
    }

    th {
        padding: 10px 20px;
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
    }

    td:first-child { border-radius: 20px 0 0 20px; }
    td:last-child { border-radius: 0 20px 20px 0; }

    tr:hover td {
        background: #ccfbf1;
        transform: translateY(-2px);
    }

    /* Role Badge */
    .role-badge {
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .role-admin { background: #dcfce7; color: #15803d; }
    .role-petugas { background: #e0e7ff; color: #4338ca; }
    .role-user { background: #fef3c7; color: #b45309; }

    .name-text { font-weight: 700; color: #1e293b; font-size: 1rem; }
    .user-handle { color: #64748b; font-family: monospace; font-size: 0.95rem; }

    /* Tombol Kembali */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: var(--dark-aqua);
        font-weight: 700;
        margin-top: 25px;
        transition: 0.3s;
    }

    .btn-back:hover {
        transform: translateX(-5px);
        color: #08665e;
    }
</style>

<div class="nav-header">
    <h1>🔑 Data Login </h1>
    <div class="nav-group">
        <a href="/logout" class="btn-logout">🚪 Logout</a>
    </div>
</div>

<div class="main-container">
    <div class="data-card">
        <h2>👤 Data Login Pengguna</h2>

        <table>
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Hak Akses</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <span class="name-text">✨ {{ $u->NamaLengkap }}</span>
                    </td>
                    <td>
                        <span class="user-handle">@<span>{{ $u->Username }}</span></span>
                    </td>
                    <td>
                        @php $role = strtolower($u->role); @endphp
                        <span class="role-badge {{ $role == 'admin' ? 'role-admin' : ($role == 'petugas' ? 'role-petugas' : 'role-user') }}">
                            {{ $role == 'admin' ? '👑' : ($role == 'petugas' ? '🛠️' : '👤') }} 
                            {{ strtoupper($u->role) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="/admin" class="btn-back">⬅️ Kembali ke Dashboard</a>
    </div>
</div>