@extends('layouts.app')

@section('title', 'Alert Insomnia - Sleepy Panda')

@section('content')
<h1 class="page-title">Alert Insomnia</h1>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-bottom: 25px;">
    <div class="stat-card">
        <div class="stat-label">Total Alerts</div>
        <div class="stat-content">
            <i class="bi bi-exclamation-triangle stat-icon" style="color: var(--accent-red);"></i>
            <span class="stat-value">24</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Severe Cases</div>
        <div class="stat-content">
            <i class="bi bi-exclamation-circle stat-icon" style="color: var(--accent-red);"></i>
            <span class="stat-value">8</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Moderate Cases</div>
        <div class="stat-content">
            <i class="bi bi-exclamation-triangle stat-icon" style="color: var(--accent-orange);"></i>
            <span class="stat-value">12</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Mild Cases</div>
        <div class="stat-content">
            <i class="bi bi-info-circle stat-icon" style="color: var(--accent-teal);"></i>
            <span class="stat-value">4</span>
        </div>
    </div>
</div>

<!-- Alert Cards -->
<div class="alert-list">
    @foreach([
        ['name' => 'Sarah Johnson', 'time' => '03:45', 'duration' => '2.5 jam', 'status' => 'Severe', 'date' => '2024-01-15'],
        ['name' => 'Michael Brown', 'time' => '04:30', 'duration' => '3 jam', 'status' => 'Moderate', 'date' => '2024-01-15'],
        ['name' => 'Lisa Anderson', 'time' => '02:15', 'duration' => '4 jam', 'status' => 'Mild', 'date' => '2024-01-14'],
        ['name' => 'David Miller', 'time' => '01:30', 'duration' => '2 jam', 'status' => 'Severe', 'date' => '2024-01-14'],
        ['name' => 'Emma Wilson', 'time' => '05:00', 'duration' => '3.5 jam', 'status' => 'Moderate', 'date' => '2024-01-14'],
        ['name' => 'Robert Taylor', 'time' => '03:20', 'duration' => '4.5 jam', 'status' => 'Mild', 'date' => '2024-01-13'],
        ['name' => 'Jennifer Lee', 'time' => '02:45', 'duration' => '2 jam', 'status' => 'Severe', 'date' => '2024-01-13'],
        ['name' => 'James Wilson', 'time' => '04:15', 'duration' => '3 jam', 'status' => 'Moderate', 'date' => '2024-01-12'],
    ] as $alert)
    <div class="alert-card">
        <div class="alert-icon">
            <i class="bi bi-exclamation-triangle"></i>
        </div>
        <div class="alert-content">
            <div class="user-id">{{ $alert['name'] }}</div>
            <div class="alert-details">Tidur: {{ $alert['time'] }} • Durasi: {{ $alert['duration'] }} • Tanggal: {{ $alert['date'] }}</div>
        </div>
        <div class="alert-time">
            <span class="alert-status {{ strtolower($alert['status']) }}" style="display: block; margin-bottom: 5px;">{{ $alert['status'] }}</span>
            <span style="font-size: 9px; color: var(--text-secondary);">{{ \Carbon\Carbon::parse($alert['date'])->diffForHumans() }}</span>
        </div>
    </div>
    @endforeach
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .alert-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .alert-card {
        background-color: var(--card-dark);
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 8px;
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .alert-icon {
        width: 28px;
        height: 28px;
        background-color: rgba(239, 68, 68, 0.2);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-red);
        flex-shrink: 0;
        font-size: 14px;
    }

    .alert-content {
        flex: 1;
    }

    .alert-content .user-id {
        font-size: 11px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .alert-content .alert-details {
        font-size: 10px;
        color: var(--text-secondary);
        margin-top: 3px;
    }

    .alert-time {
        font-size: 9px;
        color: var(--text-secondary);
        text-align: right;
    }

    .alert-status {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .alert-status.severe {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .alert-status.moderate {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
    }

    .alert-status.mild {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }
</style>
@endpush
