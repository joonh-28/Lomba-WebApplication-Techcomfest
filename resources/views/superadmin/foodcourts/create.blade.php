@extends('layouts.dashboard')

@section('title', 'Add New Food Court - Superadmin')

@section('sidebar-icon')
    <img src="{{ asset('icons/Administrator.svg') }}" alt="Admin" width="20" height="20">
@endsection

@section('sidebar-nav')
<a href="{{ route('superadmin.dashboard') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('superadmin.foodcourts.index') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Food-Court.svg') }}" alt="Foodcourts" width="20" height="20" style="filter: brightness(0) invert(1);">
    </span>
    <span>Foodcourts</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Add New Food Court</h1>
    <div class="header-info">
        <a href="{{ route('superadmin.foodcourts.index') }}" class="btn btn-secondary">← Back to Food Courts</a>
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

<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Food Court Information</h2>
    </div>

    <form action="{{ route('superadmin.foodcourts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <h3 style="color: var(--color-primary); margin-bottom: 1rem; margin-top: 1rem;">Food Court Details</h3>
        
        <div class="form-group">
            <label for="name">Food Court Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="location">Location *</label>
            <input type="text" id="location" name="location" class="form-control" value="{{ old('location') }}" required>
            <small style="color: #666;">e.g., Jakarta, Jogja, Surabaya</small>
        </div>

        <div class="form-group">
            <label for="address">Full Address</label>
            <textarea id="address" name="address" class="form-control">{{ old('address') }}</textarea>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="banner_image">Banner Image</label>
            <input type="file" id="banner_image" name="banner_image" class="form-control" accept="image/*">
            <small style="color: #666;">Recommended size: 1200x400px. Max 2MB, formats: JPG, PNG, GIF</small>
        </div>

        <hr style="margin: 2rem 0; border: none; border-top: 2px solid var(--color-light);">

        <h3 style="color: var(--color-primary); margin-bottom: 1rem;">Owner Account</h3>
        <p style="color: #666; margin-bottom: 1rem;">Create a login account for the food court owner</p>

        <div class="form-group">
            <label for="owner_name">Owner Name *</label>
            <input type="text" id="owner_name" name="owner_name" class="form-control" value="{{ old('owner_name') }}" required>
        </div>

        <div class="form-group">
            <label for="owner_email">Email *</label>
            <input type="email" id="owner_email" name="owner_email" class="form-control" value="{{ old('owner_email') }}" required>
        </div>

        <div class="form-group">
            <label for="owner_password">Password *</label>
            <input type="password" id="owner_password" name="owner_password" class="form-control" required minlength="8">
            <small style="color: #666;">Minimum 8 characters</small>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Create Food Court</button>
            <a href="{{ route('superadmin.foodcourts.index') }}" class="btn btn-secondary" style="flex: 1;">Cancel</a>
        </div>
    </form>
</div>
@endsection
