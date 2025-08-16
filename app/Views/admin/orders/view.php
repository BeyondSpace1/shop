<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-eye me-2"></i>Order Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="<?= base_url('admin/orders') ?>" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i>Back to Orders
        </a>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print
        </button>
    </div>
</div>

<?php if (isset($order) && !empty($order)): ?>
<div class="row">
    <!-- Order Information -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order #<?= $order['id'] ?></h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Customer:</strong> <?= esc($order['username']) ?></p>
                        <p><strong>Order Date:</strong> <?= date('M d, Y H:i', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Amount:</strong> ₹<?= number_format($order['total_amount'], 2) ?></p>
                        <p><strong>Status:</strong> 
                            <span class="badge <?= $order['payment_status'] === 'paid' ? 'bg-success' : 'bg-warning' ?> fs-6">
                                <?= ucfirst($order['payment_status']) ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order Items</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($order['items'])): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td><?= esc($item['name']) ?></td>
                                    <td>₹<?= number_format($item['price'], 2) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-active">
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th>₹<?= number_format($order['total_amount'], 2) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No items found in this order</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order Summary</h6>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col">Order ID:</div>
                    <div class="col-auto"><strong>#<?= $order['id'] ?></strong></div>
                </div>
                <div class="row mb-2">
                    <div class="col">Items:</div>
                    <div class="col-auto"><strong><?= count($order['items']) ?></strong></div>
                </div>
                <div class="row mb-2">
                    <div class="col">Subtotal:</div>
                    <div class="col-auto">₹<?= number_format($order['total_amount'], 2) ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col">Tax:</div>
                    <div class="col-auto">₹0.00</div>
                </div>
                <div class="row mb-2">
                    <div class="col">Shipping:</div>
                    <div class="col-auto">₹0.00</div>
                </div>
                <hr>
                <div class="row">
                    <div class="col"><strong>Total:</strong></div>
                    <div class="col-auto"><strong>₹<?= number_format($order['total_amount'], 2) ?></strong></div>
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
            </div>
            <div class="card-body">
                <?php if ($order['payment_status'] === 'pending'): ?>
                    <button class="btn btn-success w-100 mb-2" onclick="markAsPaid(<?= $order['id'] ?>)">
                        <i class="fas fa-check me-2"></i>Mark as Paid
                    </button>
                <?php endif; ?>

                <button class="btn btn-info w-100 mb-2" onclick="sendInvoice(<?= $order['id'] ?>)">
                    <i class="fas fa-envelope me-2"></i>Send Invoice
                </button>

                <button class="btn btn-warning w-100 mb-2" onclick="refundOrder(<?= $order['id'] ?>)">
                    <i class="fas fa-undo me-2"></i>Process Refund
                </button>

                <button class="btn btn-danger w-100" onclick="cancelOrder(<?= $order['id'] ?>)">
                    <i class="fas fa-times me-2"></i>Cancel Order
                </button>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
    <div class="card shadow">
        <div class="card-body text-center py-5">
            <i class="fas fa-exclamation-circle fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Order Not Found</h5>
            <p class="text-muted">The order you're looking for doesn't exist or has been removed.</p>
            <a href="<?= base_url('admin/orders') ?>" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Orders
            </a>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Mark order as paid
    function markAsPaid(orderId) {
        Swal.fire({
            title: 'Mark as Paid?',
            text: 'This will update the order status to paid',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, mark as paid'
        }).then((result) => {
            if (result.isConfirmed) {
                // Here you would make an AJAX call to update the order status
                Swal.fire({
                    icon: 'success',
                    title: 'Order Updated',
                    text: 'Order has been marked as paid',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            }
        });
    }

    // Send invoice
    function sendInvoice(orderId) {
        Swal.fire({
            title: 'Send Invoice',
            input: 'email',
            inputPlaceholder: 'Customer email address',
            showCancelButton: true,
            confirmButtonText: 'Send Invoice'
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                // Here you would make an AJAX call to send the invoice
                Swal.fire({
                    icon: 'success',
                    title: 'Invoice Sent',
                    text: `Invoice sent to ${result.value}`,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }

    // Process refund
    function refundOrder(orderId) {
        Swal.fire({
            title: 'Process Refund?',
            html: `
                <p>This will initiate a refund for order #${orderId}</p>
                <input type="number" id="refundAmount" class="swal2-input" placeholder="Refund amount" step="0.01" min="0">
            `,
            showCancelButton: true,
            confirmButtonText: 'Process Refund',
            preConfirm: () => {
                const amount = Swal.getPopup().querySelector('#refundAmount').value;
                if (!amount || amount <= 0) {
                    Swal.showValidationMessage('Please enter a valid refund amount');
                    return false;
                }
                return { amount };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Here you would make an AJAX call to process the refund
                Swal.fire({
                    icon: 'success',
                    title: 'Refund Processed',
                    text: `Refund of ₹${result.value.amount} has been initiated`,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    }

    // Cancel order
    function cancelOrder(orderId) {
        Swal.fire({
            title: 'Cancel Order?',
            text: 'This action cannot be undone',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel order'
        }).then((result) => {
            if (result.isConfirmed) {
                // Here you would make an AJAX call to cancel the order
                Swal.fire({
                    icon: 'success',
                    title: 'Order Cancelled',
                    text: 'The order has been cancelled successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '<?= base_url('admin/orders') ?>';
                });
            }
        });
    }

    $(document).ready(function() {
        // Animate cards on load
        anime({
            targets: '.card',
            translateY: [30, 0],
            opacity: [0, 1],
            delay: anime.stagger(100),
            duration: 600,
            easing: 'easeOutExpo'
        });
    });
</script>
<?= $this->endSection() ?>
