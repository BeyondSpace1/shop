<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit me-2"></i>Edit Product</h1>
    <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Products
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
            </div>
            <div class="card-body">
                <form id="productForm" action="<?= base_url('admin/products/update/' . $product['id']) ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= esc($product['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Price (₹) *</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?= $product['price'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?= esc($product['description']) ?></textarea>
                    </div>

                    <?php if (!empty($product['images'])): ?>
                    <div class="mb-3">
                        <label class="form-label">Current Images</label>
                        <div class="row">
                            <?php foreach ($product['images'] as $image): ?>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <img src="<?= base_url($image['image_path']) ?>" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Product Image">
                                    <div class="card-body p-2 text-center">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteImage(<?= $image['id'] ?>)">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="images" class="form-label">Add New Images</label>
                        <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                        <div class="form-text">You can select multiple images. Supported formats: JPG, PNG, GIF</div>
                    </div>

                    <div class="mb-3" id="imagePreview" style="display: none;">
                        <label class="form-label">New Images Preview</label>
                        <div class="row" id="previewContainer"></div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Details</h6>
            </div>
            <div class="card-body">
                <p><strong>Product ID:</strong> #<?= $product['id'] ?></p>
                <p><strong>Created:</strong> <?= date('M d, Y', strtotime($product['created_at'])) ?></p>
                <p><strong>Total Images:</strong> <?= count($product['images']) ?></p>
            </div>
        </div>

        <div class="card shadow mt-3">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-info w-100 mb-2" onclick="viewProduct(<?= $product['id'] ?>)">
                    <i class="fas fa-eye me-2"></i>Preview Product
                </button>
                <button type="button" class="btn btn-success w-100 mb-2" onclick="addToCart(<?= $product['id'] ?>)">
                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                </button>
                <button type="button" class="btn btn-danger w-100" onclick="deleteProduct(<?= $product['id'] ?>)">
                    <i class="fas fa-trash me-2"></i>Delete Product
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // Image preview functionality
        $('#images').on('change', function() {
            const files = this.files;
            const previewContainer = $('#previewContainer');
            previewContainer.empty();

            if (files.length > 0) {
                $('#imagePreview').show();

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        previewContainer.append(`
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <img src="${e.target.result}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Preview">
                                    <div class="card-body p-2">
                                        <small class="text-muted">${file.name}</small>
                                    </div>
                                </div>
                            </div>
                        `);
                    };

                    reader.readAsDataURL(file);
                }
            } else {
                $('#imagePreview').hide();
            }
        });

        // Form submission
        $('#productForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = $(this).find('button[type="submit"]');

            // Show loading state
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Updating...');

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Product updated successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '<?= base_url('admin/products') ?>';
                    });
                },
                error: function(xhr) {
                    let message = 'Failed to update product';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: message
                    });
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Update Product');
                }
            });
        });
    });

    // Delete image
    function deleteImage(imageId) {
        Swal.fire({
            title: 'Delete Image?',
            text: 'This action cannot be undone',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Here you would make an AJAX call to delete the image
                // For now, just reload the page
                location.reload();
            }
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
                }
            }
        });
    }

    // Show product modal (same as in products index)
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
            confirmButtonText: 'Close'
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
                                window.location.href = '<?= base_url('admin/products') ?>';
                            });
                        } else {
                            Swal.fire(
                                'Error!',
                                response.message || 'Failed to delete product',
                                'error'
                            );
                        }
                    }
                });
            }
        });
    }
</script>
<?= $this->endSection() ?>
