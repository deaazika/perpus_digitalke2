<style>
    /* Menggunakan font yang modern dan bersih */
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    /* Container Card dengan efek kaca (Glassmorphism) */
    .register-container {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        padding: 40px;
        border-radius: 25px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.2);
        width: 100%;
        max-width: 450px;
        text-align: center;
    }

    h2 {
        color: white;
        margin-bottom: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    p.subtitle {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        margin-bottom: 30px;
    }

    /* Styling Grup Input */
    .form-group {
        margin-bottom: 15px;
        text-align: left;
    }

    input, textarea {
        width: 100%;
        padding: 12px 15px;
        border: none;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.9);
        outline: none;
        font-size: 0.95rem;
        box-sizing: border-box;
        transition: 0.3s;
    }

    input:focus, textarea:focus {
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.4);
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    /* Tombol Daftar */
    button {
        width: 100%;
        padding: 14px;
        margin-top: 10px;
        border: none;
        border-radius: 10px;
        background: #667eea;
        color: white;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    button:hover {
        background: #5a67d8;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    /* Link ke Login */
    .login-link {
        margin-top: 25px;
        display: block;
        color: white;
        text-decoration: none;
        font-size: 0.9rem;
        opacity: 0.8;
        transition: 0.3s;
    }

    .login-link:hover {
        opacity: 1;
        text-decoration: underline;
    }
</style>

<div class="register-container">
    <h2>Buat Akun</h2>
    <p class="subtitle">Bergabunglah dengan perpustakaan digital kami</p>

    <form method="POST" action="/register">
        @csrf
        <div class="form-group">
            <input name="Username" placeholder="👤 Username" required>
        </div>
        
        <div class="form-group">
            <input type="password" name="Password" placeholder="🔒 Password" required>
        </div>
        
        <div class="form-group">
            <input type="email" name="Email" placeholder="✉️ Email" required>
        </div>
        
        <div class="form-group">
            <input name="NamaLengkap" placeholder="📛 Nama Lengkap" required>
        </div>
        
        <div class="form-group">
            <textarea name="Alamat" placeholder="🏠 Alamat Lengkap" required></textarea>
        </div>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <a href="/login" class="login-link">Sudah punya akun? Login di sini</a>
</div>