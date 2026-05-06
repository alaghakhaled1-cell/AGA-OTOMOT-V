<?php
$pageTitle = 'Ürünler';
require_once 'includes/header.php';

// Kategorileri al
try {
    $db = getDB();
    $catStmt = $db->query("SELECT DISTINCT vehicle_type FROM products ORDER BY vehicle_type");
    $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $categories = [];
}

$selectedBrand = $_GET['brand'] ?? '';
?>

<div class="container">
    <div class="page-header">
        <h1>Ürünler</h1>
        <p>BMW, Mercedes ve Audi için yedek parça kataloğumuz</p>
    </div>

    <div class="products-page">
        <div class="products-layout">
            <!-- Filtreler -->
            <aside class="filters-sidebar">
                <div class="filter-group">
                    <h3>🔍 Ürün Ara</h3>
                    <input type="text" class="search-input" id="searchInput" placeholder="Ürün adı yazın...">
                </div>
                <div class="filter-group">
                    <h3>🚗 Marka</h3>
                    <div class="filter-buttons" id="brandFilters">
                        <button class="filter-btn <?= $selectedBrand === '' ? 'active' : '' ?>" data-brand="">Tümü</button>
                        <button class="filter-btn <?= $selectedBrand === 'BMW' ? 'active' : '' ?>" data-brand="BMW">BMW</button>
                        <button class="filter-btn <?= $selectedBrand === 'Mercedes-Benz' ? 'active' : '' ?>" data-brand="Mercedes-Benz">Mercedes</button>
                        <button class="filter-btn <?= $selectedBrand === 'Audi' ? 'active' : '' ?>" data-brand="Audi">Audi</button>
                    </div>
                </div>
                <div class="filter-group">
                    <h3>📂 Kategori</h3>
                    <div class="filter-buttons" id="categoryFilters">
                        <button class="filter-btn active" data-category="">Tüm Kategoriler</button>
                        <?php foreach ($categories as $cat): ?>
                        <button class="filter-btn" data-category="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>

            <!-- Ürün Listesi -->
            <div>
                <p class="products-result-count" id="resultCount"></p>
                <div class="products-grid" id="productsGrid">
                    <p style="text-align:center;color:var(--text-muted);grid-column:1/-1;padding:40px;">Ürünler yükleniyor...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('productsGrid');
    const searchInput = document.getElementById('searchInput');
    const resultCount = document.getElementById('resultCount');
    let currentBrand = '<?= $selectedBrand ?>';
    let currentCategory = '';
    let searchTimeout;

    // İlk yükleme
    fetchProducts();

    // Marka filtreleri
    document.querySelectorAll('#brandFilters .filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#brandFilters .filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentBrand = btn.dataset.brand;
            fetchProducts();
        });
    });

    // Kategori filtreleri
    document.querySelectorAll('#categoryFilters .filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#categoryFilters .filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentCategory = btn.dataset.category;
            fetchProducts();
        });
    });

    // Arama
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(fetchProducts, 300);
    });

    async function fetchProducts() {
        const params = { brand: currentBrand, category: currentCategory, search: searchInput.value };
        const products = await loadProducts(grid, params);
        resultCount.textContent = products.length + ' ürün bulundu';
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
