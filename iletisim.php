<?php
$pageTitle = 'İletişim';
require_once 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>İletişim</h1>
        <p>Bizimle iletişime geçmekten çekinmeyin</p>
    </div>

    <div class="contact-page">
        <div class="contact-layout">
            <div class="contact-info-cards">
                <div class="contact-card">
                    <div class="contact-icon">📍</div>
                    <div>
                        <h3>Adresimiz</h3>
                        <p>İstanbul, Ataşehir<br>Oto Sanayi Sitesi No:42</p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">📞</div>
                    <div>
                        <h3>Telefon</h3>
                        <p>05315831618<br>05315831619</p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">✉️</div>
                    <div>
                        <h3>E-posta</h3>
                        <p>halitaga454@gmail.com</p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">🕐</div>
                    <div>
                        <h3>Çalışma Saatleri</h3>
                        <p>Pazartesi’den Cumartesi’ye kadardır;<br>Pazar günü tatildir.</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-card">
                <h2>Bize Mesaj Gönderin</h2>
                <form id="contactForm" onsubmit="return handleContact(event)">
                    <div class="form-group">
                        <label for="contactName">Ad Soyad *</label>
                        <input type="text" id="contactName" required>
                    </div>
                    <div class="form-group">
                        <label for="contactEmail">E-posta *</label>
                        <input type="email" id="contactEmail" required>
                    </div>
                    <div class="form-group">
                        <label for="contactSubject">Konu</label>
                        <input type="text" id="contactSubject">
                    </div>
                    <div class="form-group">
                        <label for="contactMessage">Mesajınız *</label>
                        <textarea id="contactMessage" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">📤 Mesaj Gönder</button>
                </form>
                <div id="contactSuccess" style="display:none;text-align:center;padding:30px;">
                    <div style="font-size:3rem;margin-bottom:12px;">✅</div>
                    <h3>Mesajınız Gönderildi!</h3>
                    <p style="color:var(--text-muted);margin-top:8px;">En kısa sürede size dönüş yapacağız.</p>
                </div>
            </div>
        </div>

        <div class="contact-map">
            <iframe 
                src="https://maps.google.com/maps?q=İstanbul,+Ataşehir+Oto+Sanayi+Sitesi+No:42&output=embed" 
                width="100%" 
                height="400" 
                style="border:0; border-radius: 8px;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>

<script>
async function handleContact(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '⏳ Gönderiliyor...';

    const d = {
        name: document.getElementById('contactName').value,
        email: document.getElementById('contactEmail').value,
        subject: document.getElementById('contactSubject').value,
        message: document.getElementById('contactMessage').value
    };

    try {
        const res = await fetch('api/contact.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(d)
        });
        const data = await res.json();
        
        if (data.success) {
            document.getElementById('contactForm').style.display = 'none';
            document.getElementById('contactSuccess').style.display = 'block';
        } else {
            Swal.fire({
                title: 'Hata',
                text: data.error || 'Gönderim başarısız.',
                icon: 'error',
                confirmButtonText: 'Tamam'
            });
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (err) {
        Swal.fire({
            title: 'Hata',
            text: 'Sunucuya bağlanılamadı. Lütfen tekrar deneyin.',
            icon: 'error',
            confirmButtonText: 'Tamam'
        });
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
    return false;
}
</script>

<?php require_once 'includes/footer.php'; ?>
