<div class="form-wrapper sign-up">
    <form action="{{ route('register') }}" method="POST">
        @csrf {{-- ¡Obligatorio para seguridad! --}}
        <h2>Register</h2>
        <div class="input-group">
            <input type="text" name="name" required>
            <label>Username</label>
        </div>
        <div class="input-group">
            <input type="email" name="email" required>
            <label>Email</label>
        </div>
        <div class="input-group">
            <input type="password" name="password" required>
            <label>Password</label>
        </div>
        <button type="submit" class="btn">Registrarse</button>
        <div class="sign-link">
            <p>Already have an account? <a href="#" class="signIn-link">Sign In</a></p>
        </div>
    </form>
</div>

<div class="form-wrapper sign-in">
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <h2>Login</h2>
        <div class="input-group">
            <input type="email" name="email" required>
            <label>Email</label>
        </div>
        <div class="input-group">
            <input type="password" name="password" required>
            <label>Password</label>
        </div>
        <div class="forgot-pass">
            <a href="#">Forgot Password?</a>
        </div>
        <button type="submit" class="btn">Login</button>
        
        {{-- Botón para Laravel Socialite (Google) --}}
        <a href="{{ url('/auth/google/redirect') }}" class="btn" style="background: #4285F4; margin-top: 10px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
            Login con Google
        </a>

        <div class="sign-link">
            <p>Don't have an account? <a href="#" class="signUp-link">Sign Up</a></p>
        </div>
    </form>
</div>