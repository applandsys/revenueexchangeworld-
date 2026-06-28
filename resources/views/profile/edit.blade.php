@extends('layouts.dashboard')

@section('content')
    @php
        $user = auth()->user();
        $initials = collect(explode(' ', $user->name))
            ->filter()
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');
    @endphp

    <div class="profile-page">
        <div class="mb-4">
            <h5 class="mb-0">Profile</h5>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-hero mb-4">
            <div class="profile-cover"></div>
            <div class="profile-identity">
                <div class="profile-avatar">{{ $initials ?: 'IN' }}</div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h3 class="mb-0">{{ $user->name }}</h3>
                        <span class="badge bg-primary">{{ ucfirst($user->role ?? 'user') }}</span>
                    </div>
                    <p class="text-white-muted mb-0">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        <div class="profile-card mb-4">
            <div class="profile-card-header">
                <h5 class="mb-2"><i class="bi bi-person me-2"></i>Account Information</h5>
                <p class="text-white-muted mb-0">Manage your personal information.</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="p-4">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-white-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-white-muted"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="role" class="form-label">Role</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-white-muted"><i class="bi bi-shield"></i></span>
                        <input type="text" id="role" value="{{ ucfirst($user->role ?? 'user') }}" class="form-control" disabled>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-light">Save Changes</button>
                </div>
            </form>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <h5 class="mb-2"><i class="bi bi-lock me-2"></i>Security</h5>
                <p class="text-white-muted mb-0">Change your password.</p>
            </div>

            <form method="POST" action="{{ route('profile.password.update') }}" class="p-4">
                @csrf
                @method('PUT')

                @if (session('password_error'))
                    <div class="alert alert-danger">Please fix the password errors below.</div>
                @endif

                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" name="current_password" id="current_password" class="form-control {{ $errors->getBag('password')->has('current_password') ? 'is-invalid' : '' }}">
                    @if ($errors->getBag('password')->has('current_password'))
                        <div class="invalid-feedback">{{ $errors->getBag('password')->first('current_password') }}</div>
                    @endif
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" name="password" id="password" class="form-control {{ $errors->getBag('password')->has('password') ? 'is-invalid' : '' }}">
                        @if ($errors->getBag('password')->has('password'))
                            <div class="invalid-feedback">{{ $errors->getBag('password')->first('password') }}</div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-light">Change Password</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .profile-page {
            max-width: 700px;
            margin: 0 auto;
        }

        .profile-hero,
        .profile-card {
            background: #151515;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            overflow: hidden;
        }

        .profile-cover {
            background:
                linear-gradient(90deg, rgba(255,255,255,.08), rgba(255,255,255,.02)),
                repeating-linear-gradient(90deg, rgba(255,255,255,.025) 0 1px, transparent 1px 34px);
            height: 110px;
        }

        .profile-identity {
            align-items: center;
            display: flex;
            gap: 18px;
            padding: 0 24px 28px;
            transform: translateY(-18px);
        }

        .profile-avatar {
            align-items: center;
            background: linear-gradient(135deg, var(--rew-gold-light), var(--rew-gold-dark));
            color: #1a1400;
            border: 4px solid #151515;
            border-radius: 50%;
            display: flex;
            flex: 0 0 84px;
            font-size: 30px;
            font-weight: 800;
            height: 84px;
            justify-content: center;
            width: 84px;
        }

        .profile-card-header {
            border-bottom: 1px solid #2a2a2a;
            padding: 24px;
        }
    </style>
@endsection
