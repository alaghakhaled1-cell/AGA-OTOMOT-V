<?php
$pageTitle = 'Giriş Yap';
require_once 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>

<div class="container" style="max-width: 500px; padding: 60px 24px;">
    <div class="page-header" style="text-align: center; border-bottom: none; margin-bottom: 20px;">
        <h1>Giriş Yap</h1>
        <p>Hesabınıza erişmek için bilgilerinizi girin</p>
    </div>

    <div class="contact-form-card" style="margin: 0 auto;">
        <form id="loginForm" onsubmit="return handleLogin(event)">
            <div class="form-group">
                <label for="loginEmail">E-posta</label>
                <input type="email" id="loginEmail" required>
            </div>
            <div class="form-group">
                <label for="loginPassword">Şifre</label>
                <input type="password" id="loginPassword" required>
            </div>
            
            <div id="loginError" style="color: var(--danger); margin-bottom: 15px; display: none; font-size: 0.9rem;"></div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Giriş Yap</button>
        </form>

        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: var(--text-muted);">
            Hesabınız yok mu? <a href="register.php" style="color: var(--accent); font-weight: 600;">Hemen Kayıt Olun</a>
        </p>
    </div>
</div>

<script>
async function handleLogin(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    const errorDiv = document.getElementById('loginError');
    
    btn.disabled = true;
    btn.innerHTML = '⏳ İşleniyor...';
    errorDiv.style.display = 'none';

    try {
        const res = await fetch('api/auth.php?action=login', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                email: document.getElementById('loginEmail').value,
                password: document.getElementById('loginPassword').value
            })
        });
        const data = await res.json();
        
        if (data.success) {
            window.location.href = 'index.php';
        } else {
            errorDiv.innerText = data.error || 'Giriş başarısız.';
            errorDiv.style.display = 'block';
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (err) {
        errorDiv.innerText = 'Sunucuya bağlanılamadı.';
        errorDiv.style.display = 'block';
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
