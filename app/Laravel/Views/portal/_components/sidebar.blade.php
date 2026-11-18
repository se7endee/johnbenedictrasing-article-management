@php
    $nav = [
        'Dashboard' => [route('portal.dashboard'), 'bi bi-house'],
        'About Us' => [route('portal.dashboard'), 'bi bi-house'],
    ];
@endphp


<div class="sidebar" id="sidebar">
    <nav class="nav flex-column mt-2">
        <a href="{{ route('portal.dashboard') }}" class="nav-link active">
            <i class="bi bi-house me-2"></i>
            Dashboard
        </a>
        <a href="{{ route('portal.account_management.index') }}" class="nav-link">
            <i class="bi bi-person me-2"></i>
            Account Management
        </a>
        <a href="#" class="nav-link d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-chat me-2"></i>
                Messages
            </div>
            <span class="notification-badge">3</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-person me-2"></i>
            Profile
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-calendar me-2"></i>
            Calendar
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-graph-up me-2"></i>
            Analytics
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-folder me-2"></i>
            Projects
        </a>
    </nav>

    <div class="p-3 mt-3">
        <h6 class="text-muted mb-3">Recent Activity</h6>
        <div class="d-flex align-items-center mb-3">
            <div class="bg-light rounded p-2 me-2">
                <i class="bi bi-file-text"></i>
            </div>
            <div>
                <small class="d-block">Updated Project Files</small>
                <small class="text-muted">2 hours ago</small>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <div class="bg-light rounded p-2 me-2">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <small class="d-block">Team Meeting</small>
                <small class="text-muted">4 hours ago</small>
            </div>
        </div>
    </div>
</div>
