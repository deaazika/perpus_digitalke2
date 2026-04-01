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
        background-color: #92c5b9;
        margin: 0;
        padding: 0;
        color: #2d3436;
    }

    nav {
        background: var(--gradient-aqua);
        padding: 20px 50px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .nav-brand { 
        font-weight: 800; 
        font-size: 1.6rem; 
        color: white; 
    }
    
    .nav-links {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .nav-links a {
        text-decoration: none;
        color: white;
        background: rgba(255, 255, 255, 0.2);
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .nav-links a:hover {
        background: white;
        color: var(--dark-aqua);
    }

    .btn-logout { 
        background: var(--logout-red) !important; 
    }

    .container { padding: 40px 50px; }

    h3 {
        font-size: 1.6rem;
        margin-bottom: 30px;
        color: white;
        font-weight: 800;
    }

    .book-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 30px;
    }

    .book-card {
        background: var(--card-white);
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        text-align: center;
        padding-bottom: 25px;
    }

    .book-card img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }

    .book-card h4 {
        margin: 18px 15px 12px 15px;
        font-size: 1.1rem;
        font-weight: 800;
        color: #134e4a;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--dark-aqua);
        color: white;
        text-decoration: none;
        padding: 10px 25px;
        border-radius: 15px;
        font-size: 0.85rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        margin-top: 5px;
    }

    .btn-detail:hover { 
        background: #0f766e; 
    }
</style>

<nav>
    <div class="nav-brand">📖 Lib-Inside</div>
    <div class="nav-links">
        <a href="/logout" class="btn-logout">🚪 Logout</a>
    </div>
</nav>

<div class="container">
    <h3>✨ Daftar Buku Koleksi Terbaru</h3>

    <div class="book-grid">
        @foreach($buku as $b)
        <div class="book-card">
            <img src="/foto/{{ $b->Foto }}" alt="{{ $b->Judul }}">
            <h4>{{ $b->Judul }}</h4>

            <!-- DETAIL -->
            <a href="/buku/detail/{{ $b->BukuID }}" class="btn-detail">
                🔍 Lihat Detail
            </a>

            <!-- PINJAM -->
            <form action="/pinjam/store" method="POST">
                @csrf
                <input type="hidden" name="BukuID" value="{{ $b->BukuID }}">
                <button type="submit" class="btn-detail">
                    📚 Pinjam
                </button>
            </form>

        </div>
        @endforeach
    </div>
</div>