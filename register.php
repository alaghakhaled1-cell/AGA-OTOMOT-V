<?php
$pageTitle = 'Kayıt Ol';
require_once 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>

<div class="container" style="max-width: 500px; padding: 60px 24px;">
    <div class="page-header" style="text-align: center; border-bottom: none; margin-bottom: 20px;">
        <h1>Kayıt Ol</h1>
        <p>Hemen yeni bir hesap oluşturun</p>
    </div>

    <div class="contact-form-card" style="margin: 0 auto;">
        <form id="registerForm" onsubmit="return handleRegister(event)">
            <div class="form-group">
                <label for="regName">Ad Soyad</label>
                <input type="text" id="regName" required>
            </div>
            <div class="form-group">
                <label for="regEmail">E-posta</label>
                <input type="email" id="regEmail" required>
            </div>
            <div class="form-group">
                <label for="regPassword">Şifre</label>
                <input type="password" id="regPassword" minlength="6" required>
            </div>
            
            <div id="regError" style="color: var(--danger); margin-bottom: 15px; display: none; font-size: 0.9rem;"></div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Kayıt Ol</button>
        </form>

        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: var(--text-muted);">
            Zaten hesabınız var mı? <a href="login.php" style="color: var(--accent); font-weight: 600;">Giriş Yapın</a>
        </p>
    </div>
</div>

<script>
async function handleRegister(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    const errorDiv = document.getElementById('regError');
    
    btn.disabled = true;
    btn.innerHTML = '⏳ İşleniyor...';
    errorDiv.style.display = 'none';

    try {
        const res = await fetch('api/auth.php?action=register', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                name: document.getElementById('regName').value,
                email: document.getElementById('regEmail').value,
                password: document.getElementById('regPassword').value
            })
        });
        const data = await res.json();
        
        if (data.success) {
            Swal.fire({
                title: 'Başarılı!',
                text: 'Kayıt başarılı! Lütfen giriş yapınız.',
                icon: 'success',
                confirmButtonText: 'Tamam'
            }).then(() => {
                window.location.href = 'login.php';
            });
        } else {
            errorDiv.innerText = data.error || 'Kayıt başarısız.';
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
