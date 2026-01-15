@extends('layouts.app')

@section('title', 'Database User - Sleepy Panda')

@section('content')
<!-- Stats Cards Row -->
<div class="stats-grid" style="margin-bottom: 25px;">
    <div class="stat-card" style="display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon-wrapper blue" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(59, 130, 246, 0.2); color: #3b82f6;">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary) !important;">{{ $stats['total'] ?? 4500 }}</div>
            <div class="stat-label" style="font-size: 0.85rem; color: var(--text-secondary);">Total Users</div>
        </div>
    </div>
    <div class="stat-card" style="display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon-wrapper green" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(34, 197, 94, 0.2); color: #22c55e;">
            <i class="bi bi-person-check-fill"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary) !important;">{{ $stats['active'] ?? 3200 }}</div>
            <div class="stat-label" style="font-size: 0.85rem; color: var(--text-secondary);">Active Users</div>
        </div>
    </div>
    <div class="stat-card" style="display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon-wrapper teal" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(20, 184, 166, 0.2); color: #14b8a6;">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary) !important;">{{ $stats['new'] ?? 156 }}</div>
            <div class="stat-label" style="font-size: 0.85rem; color: var(--text-secondary);">New Users</div>
        </div>
    </div>
    <div class="stat-card" style="display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon-wrapper red" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(239, 68, 68, 0.2); color: #ef4444;">
            <i class="bi bi-person-x-fill"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary) !important;">{{ $stats['inactive'] ?? 144 }}</div>
            <div class="stat-label" style="font-size: 0.85rem; color: var(--text-secondary);">Inactive Users</div>
        </div>
    </div>
</div>

<!-- Filter and Search Bar -->
<div class="filter-bar mb-4" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 25px;">
    <div class="search-box" style="position: relative; flex: 1; max-width: 400px;">
        <i class="bi bi-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
        <input type="text" class="form-control" placeholder="Search users..." id="searchInput" style="background-color: var(--card-dark); border: 1px solid var(--border-color); border-radius: 8px; padding: 0.75rem 1rem 0.75rem 2.75rem; color: var(--text-primary); width: 100%;">
    </div>
    <div class="filter-actions" style="display: flex; gap: 0.5rem;">
        <div class="dropdown">
            <button class="btn btn-filter dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown" style="background-color: var(--card-dark); border: 1px solid var(--border-color); color: var(--text-primary); padding: 0.75rem 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <i class="bi bi-sort-down"></i> Sort by
            </button>
            <ul class="dropdown-menu dropdown-menu-dark">
                <li><a class="dropdown-item" href="#">Name A-Z</a></li>
                <li><a class="dropdown-item" href="#">Name Z-A</a></li>
                <li><a class="dropdown-item" href="#">Last Active</a></li>
                <li><a class="dropdown-item" href="#">Status</a></li>
            </ul>
        </div>
        <button class="btn btn-filter" onclick="location.reload()" style="background-color: var(--card-dark); border: 1px solid var(--border-color); color: var(--text-primary); padding: 0.75rem 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>
</div>

<!-- Users Table -->
<div class="table-card" style="background-color: var(--card-dark) !important; border-radius: 10px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table user-table data-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Sleep Status</th>
                    <th>Status</th>
                    <th>Last Active</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users ?? [] as $user)
                <tr>
                    <td>
                        <div class="user-cell" style="display: flex; align-items: center; gap: 0.75rem;">
                            <div class="user-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=14b8a6&color=fff&size=40" alt="{{ $user->name }}" style="width: 40px; height: 40px; border-radius: 50%;">
                            </div>
                            <div class="user-info">
                                <div class="user-name" style="font-weight: 500; color: var(--text-primary);">{{ $user->name }}</div>
                                <div class="user-role" style="font-size: 0.8rem; color: var(--text-secondary);">{{ ucfirst($user->role ?? 'User') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="contact-info">
                            <div class="contact-email" style="color: var(--text-primary);">{{ $user->email }}</div>
                            <div class="contact-phone" style="font-size: 0.8rem; color: var(--text-secondary);">{{ $user->phone ?? '+62 812-3456-7890' }}</div>
                        </div>
                    </td>
                    <td>
                        @php
                            $sleepStatus = ['Normal', 'Insomnia', 'Good', 'Excellent'];
                            $status = $sleepStatus[array_rand($sleepStatus)];
                            $statusClass = match($status) {
                                'Normal' => 'normal',
                                'Insomnia' => 'insomnia',
                                'Good' => 'good',
                                'Excellent' => 'excellent',
                                default => 'normal'
                            };
                        @endphp
                        <span class="sleep-status {{ $statusClass }}" style="padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;
                            @if($statusClass === 'normal') background: rgba(59, 130, 246, 0.2); color: #3b82f6;
                            @elseif($statusClass === 'insomnia') background: rgba(239, 68, 68, 0.2); color: #ef4444;
                            @elseif($statusClass === 'good') background: rgba(34, 197, 94, 0.2); color: #22c55e;
                            @else background: rgba(20, 184, 166, 0.2); color: #14b8a6;
                            @endif">{{ $status }}</span>
                    </td>
                    <td>
                        @php
                            $isActive = rand(0, 1);
                        @endphp
                        <span class="status-badge {{ $isActive ? 'active' : 'inactive' }}">
                            {{ $isActive ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="last-active" style="color: var(--text-secondary); font-size: 0.9rem;">
                            {{ $user->updated_at?->diffForHumans() ?? '2 hours ago' }}
                        </div>
                    </td>
                    <td>
                        <a href="#" class="btn-history" style="width: 36px; height: 36px; border-radius: 8px; background: rgba(20, 184, 166, 0.15); color: var(--accent-teal); display: flex; align-items: center; justify-content: center; border: none; transition: all 0.2s; text-decoration: none;">
                            <i class="bi bi-clock-history"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <!-- Demo Data -->
                @foreach([
                    ['name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'Premium', 'sleep' => 'Normal', 'status' => true],
                    ['name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'role' => 'User', 'sleep' => 'Insomnia', 'status' => true],
                    ['name' => 'Michael Brown', 'email' => 'michael@example.com', 'role' => 'Premium', 'sleep' => 'Good', 'status' => false],
                    ['name' => 'Emily Davis', 'email' => 'emily@example.com', 'role' => 'User', 'sleep' => 'Excellent', 'status' => true],
                    ['name' => 'Robert Wilson', 'email' => 'robert@example.com', 'role' => 'User', 'sleep' => 'Normal', 'status' => true],
                    ['name' => 'Lisa Anderson', 'email' => 'lisa@example.com', 'role' => 'Premium', 'sleep' => 'Insomnia', 'status' => false],
                ] as $demoUser)
                <tr>
                    <td>
                        <div class="user-cell" style="display: flex; align-items: center; gap: 0.75rem;">
                            <div class="user-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($demoUser['name']) }}&background=14b8a6&color=fff&size=40" alt="{{ $demoUser['name'] }}" style="width: 40px; height: 40px; border-radius: 50%;">
                            </div>
                            <div class="user-info">
                                <div class="user-name" style="font-weight: 500; color: var(--text-primary);">{{ $demoUser['name'] }}</div>
                                <div class="user-role" style="font-size: 0.8rem; color: var(--text-secondary);">{{ $demoUser['role'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="contact-info">
                            <div class="contact-email" style="color: var(--text-primary);">{{ $demoUser['email'] }}</div>
                            <div class="contact-phone" style="font-size: 0.8rem; color: var(--text-secondary);">+62 812-3456-7890</div>
                        </div>
                    </td>
                    <td>
                        @php
                            $statusClass = match($demoUser['sleep']) {
                                'Normal' => 'normal',
                                'Insomnia' => 'insomnia',
                                'Good' => 'good',
                                'Excellent' => 'excellent',
                                default => 'normal'
                            };
                        @endphp
                        <span class="sleep-status {{ $statusClass }}" style="padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;
                            @if($statusClass === 'normal') background: rgba(59, 130, 246, 0.2); color: #3b82f6;
                            @elseif($statusClass === 'insomnia') background: rgba(239, 68, 68, 0.2); color: #ef4444;
                            @elseif($statusClass === 'good') background: rgba(34, 197, 94, 0.2); color: #22c55e;
                            @else background: rgba(20, 184, 166, 0.2); color: #14b8a6;
                            @endif">{{ $demoUser['sleep'] }}</span>
                    </td>
                    <td>
                        <span class="status-badge {{ $demoUser['status'] ? 'active' : 'inactive' }}">
                            {{ $demoUser['status'] ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="last-active" style="color: var(--text-secondary); font-size: 0.9rem;">2 hours ago</div>
                    </td>
                    <td>
                        <a href="#" class="btn-history" style="width: 36px; height: 36px; border-radius: 8px; background: rgba(20, 184, 166, 0.15); color: var(--accent-teal); display: flex; align-items: center; justify-content: center; border: none; transition: all 0.2s; text-decoration: none;">
                            <i class="bi bi-clock-history"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Pastikan semua background dark */
    body {
        background-color: var(--primary-dark) !important;
    }
    
    .content {
        background-color: var(--primary-dark) !important;
    }
    
    .main-content {
        background-color: var(--primary-dark) !important;
    }
    
    .table-card {
        background-color: var(--card-dark) !important;
    }

    .user-table {
        background-color: var(--card-dark) !important;
    }

    .user-table thead {
        background: rgba(255, 255, 255, 0.05) !important;
    }

    .user-table thead th {
        border: none;
        padding: 1rem 1.25rem;
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background-color: rgba(255, 255, 255, 0.05) !important;
    }

    .user-table tbody {
        background-color: var(--card-dark) !important;
    }

    .user-table tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: background 0.2s;
        background-color: var(--card-dark) !important;
    }

    .user-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.03) !important;
    }

    .user-table tbody tr:last-child {
        border-bottom: none;
    }

    .user-table tbody td {
        padding: 1rem 1.25rem;
        border: none;
        vertical-align: middle;
        background-color: transparent !important;
    }

    .btn-history:hover {
        background: var(--accent-blue) !important;
        color: white !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Simple search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchValue = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.user-table tbody tr');

        rows.forEach(row => {
            const userName = row.querySelector('.user-name')?.textContent.toLowerCase() || '';
            const userEmail = row.querySelector('.contact-email')?.textContent.toLowerCase() || '';

            if (userName.includes(searchValue) || userEmail.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endpush
