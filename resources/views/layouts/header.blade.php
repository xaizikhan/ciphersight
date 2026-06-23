@php
    $title = $title ?? '';
    $subTitle = $sub_title ?? '';
@endphp

<div class="header">
    <div>
        <h1 class="header-title">{{ $title }}</h1>
        <div class="header-subtitle"> {{ $subTitle }}</div>
    </div>
    <div class="user-actions">
        <button class="btn btn-secondary"
            onclick="event.preventDefault();
            document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        {{-- <button class="btn btn-primary" onclick="runEncryption()">
            <i class="fas fa-play"></i> Run Encryption
        </button> --}}
    </div>
</div>
