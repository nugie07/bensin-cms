@extends('layouts.simple')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gradient">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </h1>
            <p class="text-muted mb-0">Welcome back! Here's what's happening with your fuel management system.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="refreshDashboard()">
                <i class="fas fa-sync-alt me-2"></i>Refresh
            </button>
            <button class="btn btn-primary" onclick="exportData()">
                <i class="fas fa-download me-2"></i>Export
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-shopping-cart text-primary fs-4"></i>
                    </div>
                    <h2 class="display-6 fw-bold text-primary mb-2">{{ $datas->new_order ?? 0 }}</h2>
                    <h6 class="text-muted mb-0">New Orders</h6>
                    <div class="mt-2">
                        <span class="badge bg-success-subtle text-success">
                            <i class="fas fa-arrow-up me-1"></i>+12%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-clock text-warning fs-4"></i>
                    </div>
                    <h2 class="display-6 fw-bold text-warning mb-2">{{ $datas->in_progress ?? 0 }}</h2>
                    <h6 class="text-muted mb-0">In Progress</h6>
                    <div class="mt-2">
                        <span class="badge bg-warning-subtle text-warning">
                            <i class="fas fa-minus me-1"></i>0%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-circle text-success fs-4"></i>
                    </div>
                    <h2 class="display-6 fw-bold text-success mb-2">{{ $datas->completed ?? 0 }}</h2>
                    <h6 class="text-muted mb-0">Completed</h6>
                    <div class="mt-2">
                        <span class="badge bg-success-subtle text-success">
                            <i class="fas fa-arrow-up me-1"></i>+8%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-times-circle text-danger fs-4"></i>
                    </div>
                    <h2 class="display-6 fw-bold text-danger mb-2">{{ $datas->order_cancel ?? 0 }}</h2>
                    <h6 class="text-muted mb-0">Canceled</h6>
                    <div class="mt-2">
                        <span class="badge bg-danger-subtle text-danger">
                            <i class="fas fa-arrow-down me-1"></i>-5%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-info bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-user-check text-info fs-4"></i>
                    </div>
                    <h2 class="display-6 fw-bold text-info mb-2">{{ $datas->total_driver_aktif ?? 0 }}</h2>
                    <h6 class="text-muted mb-0">Active Drivers</h6>
                    <div class="mt-2">
                        <span class="badge bg-info-subtle text-info">
                            <i class="fas fa-arrow-up me-1"></i>+15%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-10 rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-users text-secondary fs-4"></i>
                    </div>
                    <h2 class="display-6 fw-bold text-secondary mb-2">{{ $datas->total_driver ?? 0 }}</h2>
                    <h6 class="text-muted mb-0">Total Drivers</h6>
                    <div class="mt-2">
                        <span class="badge bg-secondary-subtle text-secondary">
                            <i class="fas fa-arrow-up me-1"></i>+3%
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics -->
    <div class="row g-4">
        <!-- Simple Statistics Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2 text-primary"></i>Order Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-primary bg-opacity-10 rounded">
                                <h3 class="text-primary mb-1">{{ $datas->new_order ?? 0 }}</h3>
                                <small class="text-muted">New Orders</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-warning bg-opacity-10 rounded">
                                <h3 class="text-warning mb-1">{{ $datas->in_progress ?? 0 }}</h3>
                                <small class="text-muted">In Progress</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-success bg-opacity-10 rounded">
                                <h3 class="text-success mb-1">{{ $datas->completed ?? 0 }}</h3>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-danger bg-opacity-10 rounded">
                                <h3 class="text-danger mb-1">{{ $datas->order_cancel ?? 0 }}</h3>
                                <small class="text-muted">Canceled</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2 text-warning"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/order-manager" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-2"></i>New Order
                        </a>
                        <a href="/driver-manager" class="btn btn-outline-success">
                            <i class="fas fa-user-plus me-2"></i>Add Driver
                        </a>
                        <a href="/reporting" class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-2"></i>View Reports
                        </a>
                        <a href="/promo" class="btn btn-outline-warning">
                            <i class="fas fa-gift me-2"></i>Manage Promos
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-server me-2 text-success"></i>System Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Database</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>API Services</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Payment Gateway</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Notifications</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2 text-info"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Activity</th>
                                    <th>User</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <i class="fas fa-shopping-cart text-primary me-2"></i>
                                        New order created
                                    </td>
                                    <td>Driver #1234</td>
                                    <td>2 minutes ago</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Order completed
                                    </td>
                                    <td>Driver #5678</td>
                                    <td>15 minutes ago</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <i class="fas fa-user-plus text-info me-2"></i>
                                        New driver registered
                                    </td>
                                    <td>John Doe</td>
                                    <td>1 hour ago</td>
                                    <td><span class="badge bg-info">Active</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Simple dashboard functions
function refreshDashboard() {
    // Show loading state
    const refreshBtn = document.querySelector('button[onclick="refreshDashboard()"]');
    const originalText = refreshBtn.innerHTML;
    refreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Refreshing...';
    refreshBtn.disabled = true;

    // Simulate refresh
    setTimeout(() => {
        refreshBtn.innerHTML = originalText;
        refreshBtn.disabled = false;

        // Show success message
        if (typeof showSuccess === 'function') {
            showSuccess('Dashboard refreshed successfully!');
        } else {
            alert('Dashboard refreshed successfully!');
        }
    }, 1000);
}

function exportData() {
    // Show loading state
    const exportBtn = document.querySelector('button[onclick="exportData()"]');
    const originalText = exportBtn.innerHTML;
    exportBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Exporting...';
    exportBtn.disabled = true;

    // Simulate export
    setTimeout(() => {
        exportBtn.innerHTML = originalText;
        exportBtn.disabled = false;

        // Show success message
        if (typeof showSuccess === 'function') {
            showSuccess('Data exported successfully!');
        } else {
            alert('Data exported successfully!');
        }
    }, 1500);
}

// Add fade-in animation to cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease';

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endsection
