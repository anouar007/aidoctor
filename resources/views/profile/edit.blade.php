@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<style>
    .profile-avatar-ring {
        width: 96px; height: 96px; border-radius: 50%;
        background: linear-gradient(135deg, #14b8a6, #0d9488);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.4rem; font-weight: 800; color: #fff;
        border: 4px solid #fff;
        box-shadow: 0 4px 20px rgba(20,184,166,0.35);
        flex-shrink: 0;
    }
    .profile-hero {
        background: linear-gradient(135deg, #0a1628 0%, #0f2844 50%, #14b8a6 140%);
        border-radius: var(--radius-lg);
        padding: 2rem 2.25rem;
        color: #fff;
        margin-bottom: 1.5rem;
    }
    .profile-section-card {
        border-radius: var(--radius-lg) !important;
        border: 1px solid var(--color-border) !important;
        overflow: hidden;
    }
    .profile-section-card .card-header {
        background: transparent !important;
        border-bottom: 1px solid var(--color-border) !important;
        padding: 1rem 1.5rem !important;
        display: flex; align-items: center; gap: 10px;
    }
    .section-icon {
        width: 32px; height: 32px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; flex-shrink: 0;
    }
    .profile-stat {
        text-align: center; padding: 0.75rem 1rem;
        border-right: 1px solid rgba(255,255,255,0.12);
    }
    .profile-stat:last-child { border-right: none; }
    .profile-stat .num { font-size: 1.5rem; font-weight: 800; }
    .profile-stat .lbl { font-size: 0.7rem; opacity: 0.7; text-transform: uppercase; letter-spacing: 0.5px; }
    .strength-bar-wrap { height: 4px; background: #e2e8f0; border-radius: 4px; margin-top: 4px; overflow: hidden; }
    .strength-bar { height: 100%; border-radius: 4px; transition: width 0.3s, background 0.3s; }
</style>

{{-- ── Hero Banner ── --}}
<div class="profile-hero">
    <div class="d-flex align-items-center" style="gap: 1.5rem; flex-wrap: wrap;">
        <div class="profile-avatar-ring">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name)[1] ?? auth()->user()->name, 0, 1)) }}
        </div>
        <div class="flex-grow-1">
            <h2 class="mb-0" style="font-weight: 800; font-size: 1.5rem;">{{ auth()->user()->name }}</h2>
            <div style="opacity: 0.75; font-size: 0.87rem; margin-top: 4px;">
                <i class="fas fa-envelope mr-1"></i>{{ auth()->user()->email }}
                &nbsp;·&nbsp;
                <span class="badge" style="background: rgba(20,184,166,0.25); color: #5eead4; font-size: 0.72rem; padding: 2px 10px; border-radius: 20px;">
                    {{ ucfirst(auth()->user()->role ?? 'user') }}
                </span>
            </div>
            <div style="opacity: 0.55; font-size: 0.78rem; margin-top: 4px;">
                <i class="fas fa-calendar mr-1"></i>Member since {{ auth()->user()->created_at->format('M Y') }}
            </div>
        </div>
        {{-- Quick stats --}}
        <div class="d-none d-md-flex" style="background: rgba(255,255,255,0.07); border-radius: 12px; overflow: hidden;">
            @php
                $consultCount = auth()->user()->consultations()->count();
                $apptCount    = auth()->user()->appointments()->count();
            @endphp
            <div class="profile-stat">
                <div class="num">{{ $consultCount }}</div>
                <div class="lbl">Consultations</div>
            </div>
            <div class="profile-stat">
                <div class="num">{{ $apptCount }}</div>
                <div class="lbl">Appointments</div>
            </div>
            <div class="profile-stat">
                <div class="num">{{ now()->format('Y') }}</div>
                <div class="lbl">Current Year</div>
            </div>
        </div>
    </div>
</div>

{{-- Flash --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

<div class="row">

    {{-- ── Left: Account Info ── --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow profile-section-card h-100">
            <div class="card-header">
                <div class="section-icon" style="background: rgba(20,184,166,0.12); color: var(--color-primary);">
                    <i class="fas fa-user-edit"></i>
                </div>
                <span class="font-weight-bold" style="font-size: 0.88rem;">Account Information</span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="form-group mb-4">
                        <label class="small font-weight-bold" style="color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.72rem;">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-user text-primary" style="font-size: 0.8rem;"></i>
                                </span>
                            </div>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   placeholder="Your full name" required
                                   style="border-radius: 0 10px 10px 0;">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="small font-weight-bold" style="color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.72rem;">
                            Email Address <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-envelope text-primary" style="font-size: 0.8rem;"></i>
                                </span>
                            </div>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   placeholder="you@clinic.com" required
                                   style="border-radius: 0 10px 10px 0;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold" style="color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.72rem;">Role</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-shield-alt text-primary" style="font-size: 0.8rem;"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control" disabled
                                   value="{{ ucfirst(auth()->user()->role ?? 'user') }}"
                                   style="border-radius: 0 10px 10px 0; background: #f8fafc; color: var(--color-muted);">
                        </div>
                        <div class="small text-muted mt-1"><i class="fas fa-info-circle mr-1"></i>Contact an administrator to change your role.</div>
                    </div>

                    <div class="text-right mt-4">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill font-weight-700">
                            <i class="fas fa-save mr-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Right: Change Password ── --}}
    <div class="col-lg-6 mb-4">
        <div class="card shadow profile-section-card h-100">
            <div class="card-header">
                <div class="section-icon" style="background: rgba(245,158,11,0.12); color: #f59e0b;">
                    <i class="fas fa-lock"></i>
                </div>
                <span class="font-weight-bold" style="font-size: 0.88rem;">Change Password</span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.password') }}" method="POST" id="pwd-form">
                    @csrf
                    @method('PATCH')

                    <div class="form-group mb-4">
                        <label class="small font-weight-bold" style="color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.72rem;">
                            Current Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-key text-warning" style="font-size: 0.8rem;"></i>
                                </span>
                            </div>
                            <input type="password" name="current_password" id="cur_pwd"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   placeholder="Enter current password" required
                                   style="border-radius: 0 0 0 0;">
                            <div class="input-group-append">
                                <button class="btn btn-light border toggle-pwd" type="button" data-target="cur_pwd"
                                        style="border-radius: 0 10px 10px 0; border-left: none;">
                                    <i class="fas fa-eye" style="font-size: 0.8rem; color: var(--color-muted);"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold" style="color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.72rem;">
                            New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-lock text-warning" style="font-size: 0.8rem;"></i>
                                </span>
                            </div>
                            <input type="password" name="password" id="new_pwd"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 characters" required
                                   oninput="calcStrength(this.value)"
                                   style="border-radius: 0 0 0 0;">
                            <div class="input-group-append">
                                <button class="btn btn-light border toggle-pwd" type="button" data-target="new_pwd"
                                        style="border-radius: 0 10px 10px 0; border-left: none;">
                                    <i class="fas fa-eye" style="font-size: 0.8rem; color: var(--color-muted);"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Strength meter --}}
                        <div class="strength-bar-wrap">
                            <div class="strength-bar" id="strength-bar" style="width:0%; background:#ef4444;"></div>
                        </div>
                        <div id="strength-label" class="small mt-1" style="color: var(--color-muted); font-size: 0.72rem;"></div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="small font-weight-bold" style="color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.72rem;">
                            Confirm New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-lock text-warning" style="font-size: 0.8rem;"></i>
                                </span>
                            </div>
                            <input type="password" name="password_confirmation" id="conf_pwd"
                                   class="form-control"
                                   placeholder="Repeat new password" required
                                   style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>

                    {{-- Tips --}}
                    <div class="p-3 mb-4" style="background: rgba(245,158,11,0.06); border-radius: 10px; border: 1px solid rgba(245,158,11,0.15);">
                        <div class="small font-weight-bold mb-1" style="color: #d97706;"><i class="fas fa-lightbulb mr-1"></i>Password tips:</div>
                        <ul class="mb-0 pl-3" style="font-size: 0.75rem; color: var(--color-muted);">
                            <li>At least 8 characters</li>
                            <li>Mix letters, numbers &amp; symbols</li>
                            <li>Avoid easily guessable words</li>
                        </ul>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-warning px-4 rounded-pill font-weight-700" style="color: #fff;">
                            <i class="fas fa-key mr-1"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
// Toggle password visibility
document.querySelectorAll('.toggle-pwd').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id = this.getAttribute('data-target');
        var input = document.getElementById(id);
        var icon  = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});

// Password strength meter
function calcStrength(val) {
    var bar   = document.getElementById('strength-bar');
    var label = document.getElementById('strength-label');
    var score = 0;
    if (val.length >= 8)                        score++;
    if (val.length >= 12)                       score++;
    if (/[A-Z]/.test(val))                      score++;
    if (/[0-9]/.test(val))                      score++;
    if (/[^A-Za-z0-9]/.test(val))              score++;

    var levels = [
        { pct: '20%', color: '#ef4444', text: 'Very Weak' },
        { pct: '40%', color: '#f97316', text: 'Weak' },
        { pct: '60%', color: '#f59e0b', text: 'Fair' },
        { pct: '80%', color: '#10b981', text: 'Strong' },
        { pct: '100%', color: '#059669', text: 'Very Strong' },
    ];
    var lvl = levels[Math.max(0, score - 1)] || levels[0];
    bar.style.width    = val ? lvl.pct : '0%';
    bar.style.background = lvl.color;
    label.textContent  = val ? lvl.text : '';
    label.style.color  = lvl.color;
}
</script>
@endpush

@endsection
