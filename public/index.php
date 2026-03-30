<?php
$pageTitle = 'ReFit - Sustainable Thrift Fashion';
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Get featured products
$featuredProducts = getProducts(8, null, null, null, null, null, 'upload_date DESC');
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Discover Sustainable Style</h1>
            <p>Every piece tells a story. Find unique, pre-loved fashion that's kind to your wallet and the planet. Join the sustainable fashion revolution with ReFit.</p>
            <a href="./products.php" class="btn btn-large">
                <i class="fas fa-leaf"></i>
                Explore Collection
            </a>
        </div>
    </div>
</section>

<section class="products-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Finds</h2>
            <p class="section-subtitle">Handpicked treasures from our latest arrivals</p>
        </div>
        
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card fade-in">
                    <div class="product-image">
                        <?php 
                        $imagePath = getImagePath($product['image_path']);
                        if (strpos($imagePath, '/placeholder.svg') === 0): ?>
                            <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php elseif ($imagePath && file_exists(__DIR__ . '/' . $imagePath)): ?>
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <img src="/placeholder.svg?height=280&width=300&text=<?php echo urlencode($product['name']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                        <div class="product-details">
                            <span>Size <?php echo htmlspecialchars($product['size']); ?></span>
                            <span><?php echo htmlspecialchars($product['brand']); ?></span>
                        </div>
                        <div class="product-condition condition-<?php echo strtolower($product['condition_status']); ?>">
                            <?php echo htmlspecialchars($product['condition_status']); ?>
                        </div>
                        <div class="product-actions">
                            <a href="./product_detail.php?id=<?php echo $product['product_id']; ?>" 
                               class="btn">View Details</a>
                            <?php if (isLoggedIn()): ?>
                                <button onclick="addToCart(<?php echo $product['product_id']; ?>)" 
                                        class="btn btn-secondary btn-icon" title="Add to Cart">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-2xl">
            <a href="./products.php" class="btn btn-outline btn-large">
                View All Products
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Why Choose ReFit?</h2>
            <p class="section-subtitle">Fashion that feels good, inside and out</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon sustainable">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>Sustainable Fashion</h3>
                <p>Reduce waste and environmental impact by giving clothes a second life. Every purchase supports a circular economy.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon affordable">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Affordable Luxury</h3>
                <p>High-quality clothing at fraction of retail prices. Designer pieces and everyday essentials for everyone.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon unique">
                    <i class="fas fa-gem"></i>
                </div>
                <h3>Unique Treasures</h3>
                <p>Discover one-of-a-kind pieces with character and history. Express your individual style sustainably.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
