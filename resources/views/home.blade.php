@extends('layouts.dashboard')

@section('content')
    <h3>Dashboard Overview</h3>
    <p class="text-muted">Monitor your publisher performance and revenue analytics</p>

    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="stat-card">
                <small>Total Revenue</small>
                <h3 class="mt-2">$0.15</h3>
                <div class="stat-down">↓ -51.6% vs last period</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <small>Total Impressions</small>
                <h3 class="mt-2">178</h3>
                <div class="stat-down">↓ -43.1% vs last period</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <small>Total Clicks</small>
                <h3 class="mt-2">8</h3>
                <div class="stat-down">↓ -55.6% vs last period</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <small>ECPM</small>
                <h3 class="mt-2">$0.84</h3>
                <div class="stat-down">↓ -14.9% vs last period</div>
            </div>
        </div>
    </div>
@endsection
