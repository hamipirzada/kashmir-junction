<!-- Admin Login -->
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <img src="/assets/img/logo.png" alt="Kashmir Junction">
                <h2>Admin Panel</h2>
            </div>
            <p>Sign in to access the admin dashboard</p>
        </div>
        
        <!-- Error Messages -->
        <?php if(isset($_SESSION['login_error'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            <?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
        </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['logout_message'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo $_SESSION['logout_message']; unset($_SESSION['logout_message']); ?>
        </div>
        <?php endif; ?>
        
        <form action="/KashmirJunction/admin/login" method="POST" class="login-form" x-data="loginForm()">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           x-model="form.email"
                           required 
                           class="form-control"
                           placeholder="admin@kashmirjunction.com"
                           autocomplete="email">
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input :type="showPassword ? 'text' : 'password'" 
                           id="password" 
                           name="password" 
                           x-model="form.password"
                           required 
                           class="form-control"
                           placeholder="Enter your password"
                           autocomplete="current-password">
                    <button type="button" 
                            class="password-toggle" 
                            @click="showPassword = !showPassword"
                            tabindex="-1">
                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" x-model="form.remember">
                    <span class="checkmark"></span>
                    Remember me
                </label>
            </div>
            
            <button type="submit" 
                    class="btn btn-primary btn-large btn-block"
                    :disabled="!canSubmit"
                    :class="{ 'loading': submitting }">
                <span x-show="!submitting">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </span>
                <span x-show="submitting" class="loading-text">
                    <span class="spinner"></span>
                    Signing In...
                </span>
            </button>
        </form>
        
        <div class="login-footer">
            <div class="login-demo">
                <h4>Demo Credentials</h4>
                <p><strong>Email:</strong> admin@kashmirjunction.com</p>
                <p><strong>Password:</strong> admin123</p>
                <small>Use these credentials to explore the admin panel</small>
            </div>
            
            <div class="login-links">
                <a href="/KashmirJunction/" class="back-to-site">
                    <i class="fas fa-arrow-left"></i>
                    Back to Website
                </a>
            </div>
        </div>
    </div>
    
    <div class="login-background">
        <div class="bg-overlay"></div>
        <img src="/assets/img/admin/login-bg.jpg" alt="Kashmir Valley">
    </div>
</div>

<style>
/* Login Page Styles */
.login-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    position: relative;
    overflow: hidden;
}

.login-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 0;
}

.login-background img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.3;
}

.bg-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(44, 85, 48, 0.9), rgba(26, 61, 30, 0.9));
    z-index: 1;
}

.login-card {
    background: var(--bg-white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-lg);
    width: 100%;
    max-width: 420px;
    position: relative;
    z-index: 2;
    margin: 2rem;
}

.login-header {
    padding: 2rem 2rem 1rem;
    text-align: center;
    border-bottom: 1px solid var(--border-color);
}

.login-logo {
    margin-bottom: 1rem;
}

.login-logo img {
    width: 60px;
    height: 60px;
    margin-bottom: 1rem;
}

.login-logo h2 {
    color: var(--primary-color);
    margin: 0;
    font-size: 1.75rem;
}

.login-header p {
    color: var(--text-secondary);
    margin: 0;
}

.login-form {
    padding: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--text-primary);
    font-weight: 500;
}

.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.input-group i {
    position: absolute;
    left: 1rem;
    color: var(--text-secondary);
    z-index: 3;
}

.input-group .form-control {
    padding-left: 2.5rem;
    padding-right: 2.5rem;
}

.password-toggle {
    position: absolute;
    right: 1rem;
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    z-index: 3;
    padding: 0;
}

.password-toggle:hover {
    color: var(--primary-color);
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    font-size: 0.875rem;
}

.login-footer {
    padding: 1.5rem 2rem 2rem;
    border-top: 1px solid var(--border-color);
    background: var(--bg-light);
}

.login-demo {
    background: var(--bg-white);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    text-align: center;
}

.login-demo h4 {
    margin: 0 0 0.5rem;
    color: var(--primary-color);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.login-demo p {
    margin: 0.25rem 0;
    font-size: 0.875rem;
    color: var(--text-primary);
}

.login-demo small {
    color: var(--text-secondary);
    font-size: 0.8125rem;
}

.login-links {
    text-align: center;
}

.back-to-site {
    color: var(--primary-color);
    text-decoration: none;
    font-size: 0.875rem;
    transition: var(--transition);
}

.back-to-site:hover {
    color: var(--primary-dark);
}

/* Alert Styles */
.alert {
    padding: 1rem;
    border-radius: 8px;
    margin: 1rem 2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
}

.alert-success {
    background: rgba(42, 157, 143, 0.1);
    color: var(--success-color);
    border: 1px solid rgba(42, 157, 143, 0.2);
}

.alert-error {
    background: rgba(231, 111, 81, 0.1);
    color: var(--accent-color);
    border: 1px solid rgba(231, 111, 81, 0.2);
}

/* Responsive Design */
@media (max-width: 480px) {
    .login-card {
        margin: 1rem;
    }
    
    .login-header,
    .login-form,
    .login-footer {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }
}
</style>

<script>
// Login Form Component
function loginForm() {
    return {
        form: {
            email: '',
            password: '',
            remember: false
        },
        showPassword: false,
        submitting: false,
        
        get canSubmit() {
            return this.form.email && this.form.password;
        }
    }
}
</script>