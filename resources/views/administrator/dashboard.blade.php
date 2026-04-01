<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap');

    :root {
        --gradient-main: linear-gradient(135deg, #6366f1 0%, #6e67c9 100%);
        --accent-yellow: #fbbf24;
        --bg-dark: #0f172a;
        --card-white: #ffffff;
    }

    body {
        font-family: 'Outfit', sans-serif;
        background-color: #abb5c5;
        margin: 0;
        padding: 0;
        color: #1e293b;
    }

    .nav-header {
        background: var(--gradient-main);
        padding: 25px 40px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }

    .nav-header h1 {
        margin: 0;
        font-size: 1.8rem;
    }

    .nav-menu {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .nav-menu a {
        text-decoration: none;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 700;
        transition: 0.3s;
        border: 1px solid rgba(255, 255, 255, 0.3);
        font-size: 0.9rem;
    }

    .nav-menu a:hover {
        background: white;
        color: #6366f1;
    }

    .main-container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .data-card {
        background: var(--card-white);
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }

    h3 {
        font-size: 1.5rem;
        color: #4338ca;
        margin-bottom: 20px;
    }

    input {
        padding: 10px;
        margin: 5px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    button {
        padding: 10px 15px;
        border: none;
        background: #6366f1;
        color: white;
        border-radius: 8px;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    th {
        padding: 15px;
        text-align: left;
        color: #64748b;
        font-size: 0.8rem;
    }

    td {
        background: #f8fafc;
        padding: 15px;
    }

    .badge {
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 0.75rem;
    }

    .role-admin { background: #dcfce7; color: #15803d; }
    .role-petugas { background: #e0e7ff; color: #4338ca; }
    .role-user { background: #fef3c7; color: #b45309; }
</style>

<div class="nav-header">
    <h1>⚡ Admin Panel</h1>
    <div class="nav-menu">
        <a href="/admin/ulasan">💬 Ulasan</a>
        <a href="/admin/user-login">🔑 User Login</a>
        <a href="/admin/laporan">📄 Laporan</a>
        <a href="/admin/laporan-bulanan">📅 Bulanan</a>
        <a href="/logout">🚪 Logout</a>
    </div>
</div>

<div class="main-container">

    <!-- TAMBAH PETUGAS -->
    <div class="data-card">
        <h3>➕ Tambah Petugas</h3>

        <form action="/tambah-petugas" method="POST">
            @csrf
            <input type="text" name="Username" placeholder="Username" required>
            <input type="password" name="Password" placeholder="Password" required>
            <button type="submit">Tambah</button>
        </form>
    </div>

    <!-- DATA USER -->
    <div class="data-card">
        <h3>👥 Daftar Pengguna</h3>

        <table>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
            </tr>

            @foreach($users as $u)
            <tr>
                <td>{{ $u->NamaLengkap }}</td>
                <td>{{ $u->Username }}</td>
                <td>
                    <span class="badge 
                        {{ $u->role == 'admin' ? 'role-admin' : ($u->role == 'petugas' ? 'role-petugas' : 'role-user') }}">
                        {{ $u->role }}
                    </span>
                </td>
            </tr>
            @endforeach
        </table>

    </div>

</div>