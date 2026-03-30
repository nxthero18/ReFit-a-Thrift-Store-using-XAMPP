<?php
$pageTitle = 'Products - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Get filter parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$size = $_GET['size'] ?? '';
$sort = $_GET['sort'] ?? 'upload_date DESC';

// Get products based on filters
$products = getProducts(null, $category, $search, $minPrice, $maxPrice, $size, $sort);

// Get unique categories and sizes for filters
$db = new Database();
$conn = $db->getConnection();

$categoriesStmt = $conn->query("SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);

$sizesStmt = $conn->query("SELECT DISTINCT size FROM products WHERE status = 'active' ORDER BY size");
$sizes = $sizesStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="container">
    <h1 class="text-center mb-2">Our Products</h1>
    
    <div class="search-filter-section">
        <form id="searchForm" method="GET">
            <div class="search-bar">
                <input type="text" id="searchInput" name="search" class="search-input" 
                       placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn">Search</button>
            </div>
            
            <div class="filters">
                <div class="filter-group">
                    <label for="categoryFilter">Category</label>
                    <select id="categoryFilter" name="category">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo $category === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="minPrice">Min Price</label>
                    <input type="number" id="minPrice" name="min_price" min="0" step="0.01" 
                           value="<?php echo htmlspecialchars($minPrice); ?>">
                </div>
                
                <div class="filter-group">
                    <label for="maxPrice">Max Price</label>
                    <input type="number" id="maxPrice" name="max_price" min="0" step="0.01" 
                           value="<?php echo htmlspecialchars($maxPrice); ?>">
                </div>
                
                <div class="filter-group">
                    <label for="sizeFilter">Size</label>
                    <select id="sizeFilter" name="size">
                        <option value="">All Sizes</option>
                        <?php foreach ($sizes as $s): ?>
                            <option value="<?php echo htmlspecialchars($s); ?>" 
                                    <?php echo $size === $s ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sortFilter">Sort By</label>
                    <select id="sortFilter" name="sort">
                        <option value="upload_date DESC" <?php echo $sort === 'upload_date DESC' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="price ASC" <?php echo $sort === 'price ASC' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price DESC" <?php echo $sort === 'price DESC' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="name ASC" <?php echo $sort === 'name ASC' ? 'selected' : ''; ?>>Name: A to Z</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
    
    <div class="products-grid">
        <?php if (empty($products)): ?>
            <div class="text-center" style="grid-column: 1/-1;">
                <p>No products found matching your criteria.</p>
                <a href="./products.php" class="btn mt-1">View All Products</a>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php 
                        $imagePath = getImagePath($product['image_path']);
                        if (strpos($imagePath, '/placeholder.svg') === 0): ?>
                            <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php elseif ($imagePath && file_exists(__DIR__ . '/' . $imagePath)): ?>
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <img src="/placeholder.svg?height=250&width=280&text=<?php echo urlencode($product['name']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="width:100%;height:100%;object-fit:cover;">
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                        <div class="product-details">
                            <span>Size: <?php echo htmlspecialchars($product['size']); ?></span> | 
                            <span>Brand: <?php echo htmlspecialchars($product['brand']); ?></span>
                        </div>
                        <div class="product-condition condition-<?php echo strtolower($product['condition_status']); ?>">
                            <?php echo htmlspecialchars($product['condition_status']); ?>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="./product_detail.php?id=<?php echo $product['product_id']; ?>" 
                               class="btn" style="flex: 1; text-align: center;">View Details</a>
                            <?php if (isLoggedIn()): ?>
                                <button onclick="addToCart(<?php echo $product['product_id']; ?>)" 
                                        class="btn btn-secondary">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
