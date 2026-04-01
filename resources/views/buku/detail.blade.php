<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-blue: #4f46e5;
        --soft-gray: #f9fafb;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(120deg, #e0c3fc 0%, #8ec5fc 100%);
        margin: 0; padding: 40px 20px;
        color: #333;
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
    }

    /* Header Buku */
    .buku-header {
        background: var(--glass-bg);
        padding: 30px;
        border-radius: 20px;
        display: flex;
        gap: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        align-items: center;
        margin-bottom: 30px;
    }

    .buku-header img {
        border-radius: 12px;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .buku-info h2 { margin: 0 0 15px 0; color: #1e293b; font-size: 1.8rem; }

    /* Button Pinjam */
    .btn-pinjam {
        display: inline-block;
        background: var(--primary-blue);
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-pinjam:hover { transform: scale(1.05); background: #4338ca; }

    /* List Ulasan */
    .ulasan-card {
        background: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 20px;
        border-left: 5px solid var(--primary-blue);
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .rating-tag {
        background: #fef3c7;
        color: #d97706;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
    }

    /* Balasan Admin */
    .balasan-box {
        background: #f3f4f6;
        padding: 12px;
        border-radius: 10px;
        margin: 15px 0;
        font-style: italic;
        font-size: 0.9rem;
    }

    /* Input Styling */
    textarea, input[type="text"], input[name="Rating"], input[name="Balasan"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-top: 5px;
        outline: none;
    }

    button {
        background: #10b981;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 10px;
    }

    .form-tambah-ulasan {
        background: var(--glass-bg);
        padding: 25px;
        border-radius: 20px;
        margin-top: 40px;
    }
</style>

<div class="container">
    <div class="buku-header">
        <img src="/foto/{{ $buku->Foto }}" width="150" alt="Cover Buku">
        <div class="buku-info">
            <h2>{{ $buku->Judul }}</h2>
            @if(session('role') == 'user')
    <a href="/pinjam/{{ $buku->BukuID }}" class="btn-pinjam">📖 Pinjam Buku</a>
@endif
        </div>
    </div>
    @if(session('role') == 'user')
    <a href="/pinjam/{{ $buku->BukuID }}" class="btn-pinjam">📖 Pinjam Buku</a>
@endif

    <h3>💬 Ulasan Pembaca</h3>

    @foreach($ulasan as $u)
    <div class="ulasan-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <b>{{ $u->NamaLengkap }}</b>
            <span class="rating-tag">{{ $u->Rating }} / 5 ⭐</span>
        </div>
        <p style="margin: 10px 0;">{{ $u->Ulasan }}</p>

        @if($u->Balasan)
        <div class="balasan-box">
            <strong>Admin:</strong> {{ $u->Balasan }}
        </div>
        @endif

        <form action="/ulasan/balas/{{ $u->UlasanID }}" method="POST" style="margin-top: 15px;">
            @csrf
            <div style="display: flex; gap: 10px;">
                <input name="Balasan" placeholder="Balas ulasan ini..." required>
                <button type="submit" style="margin:0; background: #6366f1;">Balas</button>
            </div>
        </form>
    </div>
    @endforeach

    <div class="form-tambah-ulasan">
        <h3>Tulis Ulasan Kamu</h3>
        <form action="/ulasan" method="POST">
            @csrf
            <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">
            
            <label>Rating (1-5):</label>
            <input name="Rating" type="number" min="1" max="5" placeholder="Contoh: 5" required>
            
            <label style="display:block; margin-top:15px;">Ulasan:</label>
            <textarea name="Ulasan" rows="4" placeholder="Apa pendapatmu tentang buku ini?" required></textarea>
            
            <button type="submit" style="width: 100%; font-size: 1rem; font-weight: bold;">Kirim Ulasan</button>
        </form>
    </div>
</div>