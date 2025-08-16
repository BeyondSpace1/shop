<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-shopping-cart me-2"></i>Orders</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-outline-secondary active" id="listView" onclick="toggleView('list')">
                <i class="fas fa-list"></i> List View
            </button>
            <button type="button" class="btn btn-outline-secondary" id="gridView" onclick="toggleView('grid')">
                <i class="fas fa-th"></i> Grid View
            </button>
        </div>
        <button class="btn btn-primary" onclick="refreshOrders()">
            <i class="fas fa-sync me-2"></i>Refresh
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Orders
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($orders ?? []) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Paid Orders
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count(array_filter($orders ?? [], function($order) { return $order['payment_status'] === 'paid'; })) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Pending Orders
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count(array_filter($orders ?? [], function($order) { return $order['payment_status'] === 'pending'; })) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Revenue
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            ₹<?= number_format(array_sum(array_column($orders ?? [], 'total_amount')), 2) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <input type="text" class="form-control" id="searchInput" placeholder="Search orders...">
            </div>
            <div class="col-md-3">
                <select class="form-control" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-control" id="sortSelect">
                    <option value="created_at">Sort by Date</option>
                    <option value="total_amount">Sort by Amount</option>
                    <option value="username">Sort by User</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100" onclick="applyFilters()">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- List View -->
<div id="listViewContainer">
    <?php if (isset($orders) && !empty($orders)): ?>
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Orders List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="ordersTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User</th>
                                <th>Items</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr data-status="<?= $order['payment_status'] ?>">
                                <td>#<?= $order['id'] ?></td>
                                <td><?= esc($order['username']) ?></td>
                                <td><?= $order['item_count'] ?? 0 ?> items</td>
                                <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $order['payment_status'] === 'paid' ? 'bg-success' : 'bg-warning' ?>">
                                        <?= ucfirst($order['payment_status']) ?>
                                    </span>
                                </td>
                                <td><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <a href="<?= base_url('admin/orders/view/' . $order['id']) ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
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
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Orders Found</h5>
                <p class="text-muted">Orders will appear here when customers make purchases.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Grid View -->
<div id="gridViewContainer" style="display: none;">
    <div class="row" id="ordersGrid">
        <?php if (isset($orders) && !empty($orders)): ?>
            <?php foreach ($orders as $index => $order): ?>
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4 order-card" data-index="<?= $index ?>" data-status="<?= $order['payment_status'] ?>">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-<?= $order['payment_status'] === 'paid' ? 'success' : 'warning' ?> text-white">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0">Order #<?= $order['id'] ?></h6>
                            <span class="badge badge-light"><?= $order['item_count'] ?? 0 ?> items</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><i class="fas fa-user me-2"></i><strong><?= esc($order['username']) ?></strong></p>
                        <p class="mb-2"><i class="fas fa-rupee-sign me-2"></i>₹<?= number_format($order['total_amount'], 2) ?></p>
                        <p class="mb-2"><i class="fas fa-calendar me-2"></i><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></p>
                        <p class="mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <span class="badge <?= $order['payment_status'] === 'paid' ? 'bg-success' : 'bg-warning' ?>">
                                <?= ucfirst($order['payment_status']) ?>
                            </span>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="<?= base_url('admin/orders/view/' . $order['id']) ?>" class="btn btn-info w-100">
                            <i class="fas fa-eye me-2"></i>View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Orders Found</h5>
                        <p class="text-muted">Orders will appear here when customers make purchases.</p>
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
        initializeFilters();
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

    // Initialize filters
    function initializeFilters() {
        $('#searchInput').on('input', applyFilters);
        $('#statusFilter').on('change', applyFilters);
        $('#sortSelect').on('change', applySorting);
    }

    // Apply filters
    function applyFilters() {
        const searchTerm = $('#searchInput').val().toLowerCase();
        const statusFilter = $('#statusFilter').val();

        if (currentView === 'list') {
            $('#ordersTable tbody tr').each(function() {
                const orderText = $(this).text().toLowerCase();
                const orderStatus = $(this).data('status');

                let showRow = true;

                if (searchTerm && !orderText.includes(searchTerm)) {
                    showRow = false;
                }

                if (statusFilter && orderStatus !== statusFilter) {
                    showRow = false;
                }

                if (showRow) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        } else {
            $('.order-card').each(function() {
                const orderText = $(this).text().toLowerCase();
                const orderStatus = $(this).data('status');

                let showCard = true;

                if (searchTerm && !orderText.includes(searchTerm)) {
                    showCard = false;
                }

                if (statusFilter && orderStatus !== statusFilter) {
                    showCard = false;
                }

                if (showCard) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }
    }

    // Apply sorting
    function applySorting() {
        const sortBy = $('#sortSelect').val();
        // For simplicity, just reload the page with sort parameter
        // In a real application, you would implement AJAX sorting
        refreshOrders();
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
            targets: '.order-card',
            scale: [0, 1],
            opacity: [0, 1],
            delay: anime.stagger(100),
            duration: 600,
            easing: 'easeOutExpo'
        });
    }

    // Refresh orders
    function refreshOrders() {
        location.reload();
    }
</script>
<?= $this->endSection() ?>
