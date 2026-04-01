<style>
    /* Mengatur background gradasi yang memenuhi layar */
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Card Login dengan efek Glassmorphism */
    .login-container {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        border: 1px solid rgba(255, 255, 255, 0.18);
        width: 350px;
        text-align: center;
    }

    h2 {
        color: white;
        margin-bottom: 30px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    /* Styling Input */
    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin: 10px 0;
        border: none;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.8);
        outline: none;
        box-sizing: border-box; /* Biar gak luber */
    }

    /* Tombol Login */
    button {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        border: none;
        border-radius: 8px;
        background: #667eea;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #764ba2;
        transform: translateY(-2px);
    }

    /* Link Register */
    a {
        color: white;
        text-decoration: none;
        font-size: 0.9rem;
        opacity: 0.8;
    }

    a:hover {
        opacity: 1;
        text-decoration: underline;
    }

    /* Alert Messages */
    .alert {
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 0.85rem;
        list-style: none;
    }
    .error { background: #ffeded; color: #ff4d4d; border: 1px solid #ff4d4d; }
    .success { background: #e6fffa; color: #2d9d78; border: 1px solid #2d9d78; }
</style>

<div class="login-container">
    <h2>Login</h2>

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <input type="text" name="Username" placeholder="Username" required>
        <input type="password" name="Password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <br>
    <a href="/register">Belum punya akun? Register</a>
</div>