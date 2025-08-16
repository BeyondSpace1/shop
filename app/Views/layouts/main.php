<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'CI Store Admin' ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
        }

        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .btn {
            border-radius: 25px;
            padding: 8px 20px;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .navbar {
            background: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .product-grid {
            display: none;
        }

        .product-card {
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: scale(1.05);
        }

        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
            transition: right 0.3s ease;
            z-index: 1050;
            overflow-y: auto;
        }

        .cart-sidebar.show {
            right: 0;
        }

        .vertical-navbar {
            position: fixed;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            background: white;
            border-radius: 50px;
            padding: 15px 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            z-index: 1040;
        }

        .vertical-navbar .nav-item {
            margin: 10px 0;
        }

        .vertical-navbar .nav-link {
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            transition: all 0.3s ease;
        }

        .vertical-navbar .nav-link:hover {
            background-color: #667eea;
            color: white;
            transform: scale(1.1);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white">CI Store</h4>
                        <small class="text-white-50">Admin Panel</small>
                    </div>

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= uri_string() == 'admin/dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/products') !== false ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>">
                                <i class="fas fa-box me-2"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/orders') !== false ? 'active' : '' ?>" href="<?= base_url('admin/orders') ?>">
                                <i class="fas fa-shopping-cart me-2"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item mt-auto">
                            <a class="nav-link" href="<?= base_url('auth/logout') ?>">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Top navbar -->
                <nav class="navbar navbar-expand-lg navbar-light mb-4 sticky-top">
                    <div class="container-fluid">
                        <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="ms-auto">
                            <span class="navbar-text">
                                Welcome, <?= session()->get('username') ?>
                            </span>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <div class="container-fluid">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Vertical Navigation (for cart) -->
    <nav class="vertical-navbar">
        <ul class="nav flex-column">
            <li class="nav-item position-relative">
                <a class="nav-link" href="#" id="cartToggle">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge" id="cartBadge">0</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('auth/logout') ?>">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="p-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Shopping Cart</h5>
                <button class="btn btn-sm btn-outline-secondary" id="closeCart">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-3" id="cartContent">
            <!-- Cart items will be loaded here -->
        </div>
        <div class="p-3 border-top">
            <div class="d-flex justify-content-between mb-3">
                <strong>Total: ₹<span id="cartTotal">0.00</span></strong>
            </div>
            <button class="btn btn-primary w-100" id="checkoutBtn">
                <i class="fas fa-credit-card me-2"></i> Checkout
            </button>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>

    <!-- List.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/2.3.1/list.min.js"></script>

    <!-- Anime.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

    <!-- Razorpay -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        // Global variables
        let cartItems = [];
        cartTotal = Number(cartTotal) || 0;

        // Initialize page
        $(document).ready(function() {
            loadCartItems();
            initializeAnimations();
        });

        // Cart functionality
        $('#cartToggle').click(function(e) {
            e.preventDefault();
            $('#cartSidebar').addClass('show');
        });

        $('#closeCart').click(function() {
            $('#cartSidebar').removeClass('show');
        });

        // Load cart items
        function loadCartItems() {
            $.ajax({
                url: '<?= base_url('api/cart') ?>',
                method: 'GET',
                data: { user_id: 1 },
                success: function(response) {
                    if (response.success) {
                        cartItems = response.data.items;
                        cartTotal = Number(response.data.total);
                        updateCartUI();
                    }
                }
            });
        }

        // Update cart UI
        function updateCartUI() {
            $('#cartBadge').text(cartItems.length);
            $('#cartTotal').text(cartTotal.toFixed(2));

            let cartHTML = '';
            cartItems.forEach(function(item) {
                cartHTML += `
                    <div class="cart-item mb-3 p-2 border rounded">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-1">${item.name}</h6>
                                <small class="text-muted">₹${item.price} x ${item.quantity}</small>
                            </div>
                            <button class="btn btn-sm btn-outline-danger remove-item" data-id="${item.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });

            $('#cartContent').html(cartHTML);
        }

        // Remove item from cart
        $(document).on('click', '.remove-item', function() {
            const itemId = $(this).data('id');

            $.ajax({
                url: `<?= base_url('api/cart/remove/') ?>${itemId}`,
                method: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        loadCartItems();
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                }
            });
        });

        // Initialize animations
        function initializeAnimations() {
            // Animate cards on page load
            anime({
                targets: '.card',
                translateY: [50, 0],
                opacity: [0, 1],
                delay: anime.stagger(100),
                duration: 800,
                easing: 'easeOutExpo'
            });
        }

        // Add to cart function
        function addToCart(productId) {
            $.ajax({
                url: '<?= base_url('api/cart/add') ?>',
                method: 'POST',
                data: {
                    user_id: 1,
                    product_id: productId,
                    quantity: 1
                },
                success: function(response) {
                    if (response.success) {
                        loadCartItems();
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                    }
                }
            });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

        }

        // Checkout functionality
        $('#checkoutBtn').click(function() {
            if (cartItems.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Empty Cart',
                    text: 'Your cart is empty!'
                });
                return;
            }

            // Get user details for checkout
            Swal.fire({
                title: 'Checkout Details',
                html: `
                    <input type="email" id="checkoutEmail" class="swal2-input" placeholder="Email" required>
                    <input type="tel" id="checkoutContact" class="swal2-input" placeholder="Contact Number" required>
                `,
                confirmButtonText: 'Proceed to Payment',
                preConfirm: () => {
                    const email = Swal.getPopup().querySelector('#checkoutEmail').value;
                    const contact = Swal.getPopup().querySelector('#checkoutContact').value;

                    if (!email || !contact) {
                        Swal.showValidationMessage('Please fill all fields');
                        return false;
                    }

                    return { email, contact };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    processCheckout(result.value.email, result.value.contact);
                }
            });
        });

        // Process checkout
        function processCheckout(email, contact) {
            $.ajax({
                url: '<?= base_url('api/checkout') ?>',
                method: 'POST',
                data: {
                    user_id: 1,
                    email: email,
                    contact: contact
                },
                success: function(response) {
                    if (response.success) {
                        const options = {
                            key: response.data.key,
                            amount: response.data.amount,
                            currency: response.data.currency,
                            order_id: response.data.order_id,
                            name: 'CI Store',
                            description: 'Purchase from CI Store',
                            handler: function(paymentResponse) {
                                verifyPayment(paymentResponse);
                            },
                            prefill: {
                                email: email,
                                contact: contact
                            },
                            theme: {
                                color: '#667eea'
                            }
                        };

                        const rzp = new Razorpay(options);
                        rzp.open();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Checkout Failed',
                            text: response.message
                        });
                    }
                }
            });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

        }

        // Verify payment
        function verifyPayment(paymentResponse) {
            $.ajax({
                url: '<?= base_url('api/payment/verify') ?>',
                method: 'POST',
                data: paymentResponse,
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Payment Successful',
                            text: 'Your order has been placed successfully!',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            loadCartItems(); // Refresh cart
                            $('#cartSidebar').removeClass('show');
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Payment Verification Failed',
                            text: response.message
                        });
                    }
                }
            });
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
