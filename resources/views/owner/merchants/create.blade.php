@extends('layouts.dashboard')

@section('title', 'Add New Merchant - Owner Dashboard')

@section('sidebar-icon', '🏢')

@section('sidebar-nav')
<a href="{{ route('owner.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('owner.merchants.index') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Restaurant.svg') }}" alt="Merchants" width="20" height="20">
    </span>
    <span>Merchants</span>
</a>
<a href="{{ route('owner.foodcourt.edit') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/edit.svg') }}" alt="Settings" width="20" height="20">
    </span>
    <span>Settings</span>
</a>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Add New Merchant</h1>
    <div class="header-actions">
        <a href="{{ route('owner.merchants.index') }}" class="btn btn-outline">← Back to Merchants</a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 1.5rem;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Merchant Information</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('owner.merchants.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <h3 style="color: var(--primary-dark); margin-bottom: 1rem; margin-top: 1rem;">Restaurant Details</h3>
            
            <div class="form-group">
                <label for="name">Restaurant Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="logo">Logo</label>
                <input type="file" id="logo" name="logo" accept="image/*">
                <small>Max 2MB, formats: JPG, PNG, GIF</small>
            </div>

            <hr style="margin: 2rem 0; border: none; border-top: 1px solid var(--border-light);">

            <h3 style="color: var(--primary-dark); margin-bottom: 1rem;">Merchant User Account</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">Create a login account for the merchant manager</p>

            <div class="form-group">
                <label for="user_name">Manager Name *</label>
                <input type="text" id="user_name" name="user_name" value="{{ old('user_name') }}" required>
            </div>

            <div class="form-group">
                <label for="user_email">Email *</label>
                <input type="email" id="user_email" name="user_email" value="{{ old('user_email') }}" required>
            </div>

            <div class="form-group">
                <label for="user_password">Password *</label>
                <input type="password" id="user_password" name="user_password" required minlength="8">
                <small>Minimum 8 characters</small>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Create Merchant</button>
                <a href="{{ route('owner.merchants.index') }}" class="btn btn-outline" style="flex: 1;">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection