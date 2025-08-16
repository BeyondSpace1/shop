<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-box me-2"></i>Products</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-outline-secondary active" id="listView" onclick="toggleView('list')">
                <i class="fas fa-list"></i> List View
            </button>
            <button type="button" class="btn btn-outline-secondary" id="gridView" onclick="toggleView('grid')">
                <i class="fas fa-th"></i> Grid View
            </button>
        </div>
        <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Product
        </a>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control" id="searchInput" placeholder="Search products...">
            </div>
            <div class="col-md-3">
                <select class="form-control" id="sortSelect">
                    <option value="name">Sort by Name</option>
                    <option value="price">Sort by Price</option>
                    <option value="created_at">Sort by Date</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-outline-primary w-100" onclick="loadProducts()">
                    <i class="fas fa-sync me-2"></i>Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<!-- List View -->
<div id="listViewContainer">
    <?php if (isset($products) && !empty($products)): ?>
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Products List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <?php
                                $images = !empty($product['images']) ? explode(',', $product['images']) : [];
                                $firstImage = !empty($images) ? $images[0] : 'assets/images/no-image.webp';
                                ?>
                                <tr>
                                    <td>
                                        <img src="<?= base_url($firstImage) ?>" 
                                             alt="<?= esc($product['name']) ?>" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"
                                             onerror="this.src='<?= base_url('assets/images/no-image.webp') ?>'">
                                    </td>
                                    <td><?= esc($product['name']) ?></td>
                                    <td>₹<?= number_format($product['price'], 2) ?></td>
                                    <td><?= esc(substr($product['description'] ?? '', 0, 100)) ?><?= strlen($product['description'] ?? '') > 100 ? '...' : '' ?></td>
                                    <td><?= date('M d, Y', strtotime($product['created_at'])) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info me-1" onclick="viewProduct(<?= $product['id'] ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success me-1" onclick="addToCart(<?= $product['id'] ?>)">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                        <a href="<?= base_url('admin/products/edit/' . $product['id']) ?>" class="btn btn-sm btn-warning me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger" onclick="deleteProduct(<?= $product['id'] ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Products Found</h5>
                <p class="text-muted">Start by adding your first product.</p>
                <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Product
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Grid View -->
<div id="gridViewContainer" style="display: none;">
    <div class="row" id="productsGrid">
        <?php if (isset($products) && !empty($products)): ?>
            <?php foreach ($products as $index => $product): ?>
                <?php
                $images = !empty($product['images']) ? explode(',', $product['images']) : [];
                $firstImage = !empty($images) ? $images[0] : 'assets/images/no-image.webp';
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4 product-card" data-index="<?= $index ?>">
                    <div class="card shadow-sm h-100">
                        <img src="<?= base_url($firstImage) ?>" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover; cursor: pointer;"
                             alt="<?= esc($product['name']) ?>"
                             onclick="viewProduct(<?= $product['id'] ?>)"
                             onerror="this.src='<?= base_url('assets/images/no-image.webp') ?>'">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($product['name']) ?></h5>
                            <p class="card-text"><?= esc(substr($product['description'] ?? '', 0, 80)) ?><?= strlen($product['description'] ?? '') > 80 ? '...' : '' ?></p>
                            <p class="text-primary fw-bold">₹<?= number_format($product['price'], 2) ?></p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="btn-group w-100">
                                <button class="btn btn-sm btn-info" onclick="viewProduct(<?= $product['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-success" onclick="addToCart(<?= $product['id'] ?>)">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <a href="<?= base_url('admin/products/edit/' . $product['id']) ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-danger" onclick="deleteProduct(<?= $product['id'] ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-box fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Products Found</h5>
                        <p class="text-muted">Start by adding your first product.</p>
                        <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Product
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let currentView = 'list';

    $(document).ready(function() {
        initializeSearch();
        animateCards();
    });

    // Toggle view
    function toggleView(view) {
        currentView = view;

        if (view === 'list') {
            $('#listViewContainer').show();
            $('#gridViewContainer').hide();
            $('#listView').addClass('active');
            $('#gridView').removeClass('active');
        } else {
            $('#listViewContainer').hide();
            $('#gridViewContainer').show();
            $('#listView').removeClass('active');
            $('#gridView').addClass('active');
            animateGridCards();
        }
    }

    // Initialize search functionality
    function initializeSearch() {
        $('#searchInput').on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            filterProducts(searchTerm);
        });
    }

    // Filter products
    function filterProducts(searchTerm) {
        if (currentView === 'list') {
            $('#productsTable tbody tr').each(function() {
                const productName = $(this).find('td:nth-child(2)').text().toLowerCase();
                const productDesc = $(this).find('td:nth-child(4)').text().toLowerCase();

                if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        } else {
            $('.product-card').each(function() {
                const productName = $(this).find('.card-title').text().toLowerCase();
                const productDesc = $(this).find('.card-text').text().toLowerCase();

                if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }
    }

    // Animate cards
    function animateCards() {
        anime({
            targets: '.card',
            translateY: [50, 0],
            opacity: [0, 1],
            delay: anime.stagger(100),
            duration: 800,
            easing: 'easeOutExpo'
        });
    }

    // Animate grid cards
    function animateGridCards() {
        anime({
            targets: '.product-card',
            scale: [0, 1],
            opacity: [0, 1],
            delay: anime.stagger(100),
            duration: 600,
            easing: 'easeOutExpo'
        });
    }

    // View product details
    function viewProduct(productId) {
        $.ajax({
            url: `<?= base_url('api/products/') ?>${productId}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    showProductModal(response.data);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load product details'
                    });
                }
            }
        });
    }

    // Show product modal
    function showProductModal(product) {
        let imagesHtml = '';
        if (product.images && product.images.length > 0) {
            product.images.forEach((image, index) => {
                imagesHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <img src="<?= base_url() ?>${image.image_path}" class="d-block w-100" style="height: 300px; object-fit: cover;" alt="Product Image">
                    </div>
                `;
            });
        } else {
            imagesHtml = `
                <div class="carousel-item active">
                    <img src="<?= base_url('assets/images/no-image.webp') ?>" class="d-block w-100" style="height: 300px; object-fit: cover;" alt="No Image">
                </div>
            `;
        }

        Swal.fire({
            title: product.name,
            html: `
                <div id="productCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        ${imagesHtml}
                    </div>
                    ${product.images && product.images.length > 1 ? `
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    ` : ''}
                </div>
                <div class="text-start">
                    <p><strong>Price:</strong> ₹${parseFloat(product.price).toFixed(2)}</p>
                    <p><strong>Description:</strong> ${product.description || 'No description available'}</p>
                    <p><strong>Created:</strong> ${new Date(product.created_at).toLocaleDateString()}</p>
                </div>
            `,
            width: '600px',
            confirmButtonText: 'Add to Cart',
            showCancelButton: true,
            cancelButtonText: 'Close'
        }).then((result) => {
            if (result.isConfirmed) {
                addToCart(product.id);
            }
        });
    }

    // Delete product
    function deleteProduct(productId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `<?= base_url('admin/products/delete/') ?>${productId}`,
                    method: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire(
                                'Deleted!',
                                response.message,
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                'Error!',
                                response.message || 'Failed to delete product',
                                'error'
                            );
                        }
                    },
                    error: function() {
                        Swal.fire(
                            'Error!',
                            'Failed to delete product',
                            'error'
                        );
                    }
                });
            }
        });
    }

    // Load products via AJAX
    function loadProducts() {
        location.reload();
    }
</script>
<?= $this->endSection() ?>
