@php
    $initials = collect(explode(' ', Auth::user()->name))
        ->map(fn($word) => strtoupper($word[0]))
        ->implode('');
    $current_route = request()->segment(1) ?? '/';
    
@endphp
<div class="sidebar">
    <div class="logo">
        <div class="logo-icon">
            <img src="{{ asset('public/assets/img/logo.png') }}" alt="CipherSight Logo" width="50" height="50">
        </div>
        <div>
            <div class="logo-text">CipherSight</div>
            <div class="logo-version">Platform v10</div>
        </div>
    </div>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="{{ route('/') }}" class="nav-link {{ $current_route == '/' ? 'active':''  }}" data-page="dashboard">
                <span class="nav-icon"><i class="fas fa-chart-bar"></i></span>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('my-images') }}" class="nav-link {{ $current_route == 'my-images' ? 'active':''  }}" data-page="my-images">
                <span class="nav-icon"><i class="fas fa-images"></i></span>
                <span>My Images</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('analytics') }}" class="nav-link {{ $current_route == 'analytics' ? 'active':''  }}" data-page="analytics">
                <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
                <span>Analytics</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('settings') }}" class="nav-link {{ $current_route == 'settings' ? 'active':''  }}" data-page="settings">
                <span class="nav-icon"><i class="fas fa-cogs"></i></span>
                <span>Settings</span>
            </a>
        </li>
    </ul>

    <div class="user-info">
        <div class="user-avatar">{{ $initials }}</div>
        <div class="user-details">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">Premium User</div>
        </div>
    </div>
</div>
