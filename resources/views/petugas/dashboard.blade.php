<style>
    :root {
        --primary-blue: #0ea5e9;
        --secondary-blue: #0284c7;
        --bg-soft: #c6dae8;
        --text-main: #0f172a;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-soft);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .dashboard-card {
        background: white;
        padding: 40px;
        border-radius: 24px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        text-align: center;
        width: 100%;
        max-width: 400px;
    }

    .icon-box {
        width: 80px;
        height: 80px;
        background: var(--bg-soft);
        border-radius: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 20px;
        font-size: 2rem;
    }

    h2 {
        color: var(--text-main);
        font-weight: 800;
        margin-bottom: 10px;
        letter-spacing: -0.025em;
    }

    p {
        color: #64748b;
        font-size: 0.95rem;
        margin-bottom: 30px;
    }

    /* Menu Link Styling */
    .menu-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        background: var(--primary-blue);
        color: white;
        text-decoration: none;
        padding: 16px;
        border-radius: 14px;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3);
    }

    .menu-link:hover {
        background: var(--secondary-blue);
        transform: translateY(-3px);
        box-shadow: 0 20px 25px -5px rgba(14, 165, 233, 0.4);
    }

    .menu-link svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    /* Footer subtle text */
    .footer-text {
        margin-top: 25px;
        font-size: 0.8rem;
        color: #94a3b8;
    }
</style>

<div class="dashboard-card">
    <div class="icon-box">👨‍💼</div>
    <h2>Dashboard Petugas</h2>
    <p>Selamat bekerja! Silakan akses menu di bawah untuk mengelola operasional perpustakaan.</p>

    <a href="/buku" class="menu-link">
        <svg viewBox="0 0 24 24"><path d="M21 4H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zM3 18V6h5v12H3zm18 0h-11V6h11v12z"/></svg>
        Kelola Data Buku
    </a>

    <div class="footer-text">
        Sistem Informasi Perpustakaan &copy; 2026
    </div>
</div>