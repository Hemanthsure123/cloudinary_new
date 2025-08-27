@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 80vh;">
    <div class="card text-center shadow-lg" style="width: 24rem; border-radius: 15px;">
        <div class="card-body">
            <div class="d-flex justify-content-center mb-4">
                <img src="{{ $user->profile_picture_url }}" class="rounded-circle" alt="User Profile Image" style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #fff;">
            </div>
            <h4 class="card-title mb-2">{{ $user->name }}</h4>
            <p class="card-text text-muted">{{ $user->email }}</p>
            <hr>
            <p class="card-text">Welcome to your profile page. You have successfully registered and logged in!</p>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="btn btn-danger mt-3">
                Logout
            </a>
        </div>
    </div>
</div>
@endsection
