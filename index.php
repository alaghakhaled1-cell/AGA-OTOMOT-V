<?php
$pageTitle = 'Ana Sayfa';
require_once 'includes/header.php';

// Öne çıkan ürünleri al
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM products WHERE featured = 1 ORDER BY RAND() LIMIT 8");
    $featuredProducts = $stmt->fetchAll();
} catch (Exception $e) {
    $featuredProducts = [];
}
?>

<!-- Hero Bölümü -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">⭐ Alman Otomobil Yedek Parça Uzmanı</div>
            <h1>Premium <span class="accent">Yedek Parça</span> İhtiyacınız İçin Doğru Adres</h1>
            <p>BMW, Mercedes ve Audi araçlarınız için orijinal kalitesinde yedek parçalar. Uygun fiyat, hızlı teslimat ve profesyonel hizmet garantisi.</p>
            <div class="hero-actions">
                <a href="urunler.php" class="btn btn-primary">🛒 Ürünleri İncele</a>
                <a href="iletisim.php" class="btn btn-outline">📞 Bize Ulaşın</a>
            </div>
        </div>
    </div>
</section>

<!-- Markalar -->
<section class="brands-section">
    <div class="container">
        <div class="section-header">
            <h2>Çalıştığımız Markalar</h2>
            <p>Almanya'nın en prestijli otomobil markaları için yedek parça tedariki</p>
        </div>

        <div class="brands-grid">
            <a href="urunler.php?brand=BMW" class="brand-card">
                <div class="brand-logo"><img src="https://i.pinimg.com/736x/8b/22/d3/8b22d376868e95b351c1d7d1ca600b37.jpg" alt="BMW" style="width:100%; height:140px; object-fit:cover; object-position: center 70%; border-radius:8px;"></div>
                <h3>BMW</h3>
                <p>3, 5, 7, X Serisi ve daha fazlası</p>
            </a>

            <a href="urunler.php?brand=Mercedes-Benz" class="brand-card">
                <div class="brand-logo"><img src="https://i.pinimg.com/736x/ec/2b/1a/ec2b1aa19f6e4fa2b97e269f1a490f18.jpg" alt="Mercedes" style="width:100%; height:140px; object-fit:cover; object-position: center 60%; border-radius:8px;"></div>
                <h3>Mercedes-Benz</h3>
                <p>C, E, S, ML Serisi ve daha fazlası</p>
            </a>

            <a href="urunler.php?brand=Audi" class="brand-card">
                <div class="brand-logo"><img src="https://i.pinimg.com/736x/e4/7d/1d/e47d1dffcc8f7d103956869739993e83.jpg" alt="Audi" style="width:100%; height:140px; object-fit:cover; object-position: center 65%; border-radius:8px;"></div>
                <h3>Audi</h3>
                <p>A3, A4, A6, Q5, Q7 ve daha fazlası</p>
            </a>
        </div>
    </div>
</section>

<!-- Öne Çıkan Ürünler -->
<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2>Öne Çıkan Ürünler</h2>
            <p>En çok tercih edilen yedek parçalarımız</p>
        </div>

        <div class="products-grid" id="featuredGrid">

            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $p): ?>

                <div class="product-card" data-brand="<?= htmlspecialchars($p['brand']) ?>">

                    <div class="product-image">
                        <span class="brand-badge"><?= htmlspecialchars($p['brand']) ?></span>

                        <?php if ($p['image'] && $p['image'] !== 'default.jpg' && file_exists('uploads/' . $p['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                            <span class="placeholder-icon">🔧</span>
                        <?php endif; ?>

                    </div>

                    <div class="product-info">

                        <span class="product-category"><?= htmlspecialchars($p['category']) ?></span>

                        <h3><?= htmlspecialchars($p['name']) ?></h3>

                        <p class="product-desc"><?= htmlspecialchars($p['description']) ?></p>

                        <div class="product-footer">
                            <span class="product-price">
                                <?= number_format($p['price'], 2, ',', '.') ?> ₺
                            </span>

                            <button class="btn-add-cart"
                                onclick='handleAddToCart(this, <?= json_encode($p) ?>)'>

                                🛒 Sepete Ekle
                            </button>
                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p style="text-align:center;color:var(--text-muted);grid-column:1/-1;padding:40px;">
                    Veritabanı bağlantısı kurulamadı veya ürün bulunamadı. Lütfen database.sql dosyasını içe aktarın.
                </p>

            <?php endif; ?>

        </div>

        <div style="text-align:center;margin-top:40px;">
            <a href="urunler.php" class="btn btn-outline">Tüm Ürünleri Gör →</a>
        </div>

    </div>
</section>

<!-- İstatistikler -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">

            <div class="stat-item">
                <h3>5000+</h3>
                <p>Ürün Çeşidi</p>
            </div>

            <div class="stat-item">
                <h3>15+</h3>
                <p>Yıllık Deneyim</p>
            </div>

            <div class="stat-item">
                <h3>50K+</h3>
                <p>Mutlu Müşteri</p>
            </div>

            <div class="stat-item">
                <h3>%100</h3>
                <p>Müşteri Memnuniyeti</p>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">

            <h2>Aradığınız Parçayı Bulamadınız mı?</h2>

            <p>Uzman ekibimiz size özel çözüm sunabilir. Hemen bize ulaşın!</p>

            <a href="iletisim.php" class="btn btn-primary">
                📞 İletişime Geç
            </a>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
