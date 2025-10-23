@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="header-section">
    <h4>Profile</h4>
</div>
<div class="d-flex justify-content-center align-items-center login-body">
    <div class="profile">
        <div class="profile-icon">
            <i class="fa-solid fa-circle-user"></i>
        </div>
        <h4>{{ $profile['username'] }}</h4>
        <div class="info">
            <p><strong>Email: </strong>{{ $profile['email'] }}</p>
            <p><strong>Role: </strong>{{ $profile['role'] }}</p>
        </div>
    </div>
</div>
@endsection

