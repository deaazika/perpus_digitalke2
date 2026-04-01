<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Pinjam</title>
    <style>
        :root {
            --primary: #4f46e5;
            --bg: #f8fafc;
            --text: #1e293b;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bg);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .confirm-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 90%;
            text-align: center;
            border-top: 6px solid var(--primary);
        }

        .icon-header {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        h2 {
            margin: 0;
            color: var(--text);
            font-size: 1.5rem;
            font-weight: 800;
        }

        .details-box {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 16px;
            margin: 25px 0;
            border: 2px dashed #cbd5e1;
        }

        .details-box p {
            margin: 0 0 5px 0;
            font-size: 0.85rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .details-box h3 {
            margin: 0;
            color: var(--primary);
            font-size: 1.2rem;
            line-height: 1.4;
        }

        button {
            width: 100%;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        button:hover {
            background-color: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }

        .btn-cancel {
            display: inline-block;
            margin-top: 20px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            color: #ef4444;
        }
    </style>
</head>
<body>

    <div class="confirm-card">
        <div class="icon-header">🔖</div>
        <h2>Konfirmasi Pinjam</h2>

        <div class="details-box">
            <p>Judul Buku</p>
            <h3>{{ $buku->Judul }}</h3>
        </div>

        <form action="/pinjam/store" method="POST">
            @csrf
            <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">
            
            <button type="submit">📖 Konfirmasi Pinjam Sekarang</button>
        </form>

        <a href="javascript:history.back()" class="btn-cancel">Batalkan Peminjaman</a>
    </div>

</body>
</html>