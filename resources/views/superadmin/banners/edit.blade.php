@extends('layouts.dashboard')

@section('title', 'Edit Landing Banner - Superadmin')

@section('sidebar-icon')
    <img src="{{ asset('icons/Administrator.svg') }}" alt="Admin" width="20" height="20">
@endsection

@section('sidebar-nav')
<a href="{{ route('superadmin.dashboard') }}" class="nav-item active">
    <span class="nav-icon">
        <img src="{{ asset('icons/Home.svg') }}" alt="Home" width="20" height="20">
    </span>
    <span>Home</span>
</a>
<a href="{{ route('superadmin.foodcourts.index') }}" class="nav-item">
    <span class="nav-icon">
        <img src="{{ asset('icons/Food-Court.svg') }}" alt="Foodcourts" width="20" height="20" style="filter: brightness(0) invert(1);">
    </span>
    <span>Foodcourts</span>
</a>
@endsection

@section('content')
<div class="header">
    <h1 class="header-title">Edit Landing Banner</h1>
    <div class="header-info">
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary">← Back to Dashboard</a>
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
        <h2 class="card-title">Banner Information</h2>
    </div>

    <form action="{{ route('superadmin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="image">Banner Image</label>
            @include('partials.image-cropper', [
                'cropperId' => 'bannerImageCropper',
                'inputId' => 'image',
                'inputName' => 'image',
                'imageUrl' => ($banner->image_original ?: $banner->image) ? Storage::disk('uploads')->url(($banner->image_original ?: $banner->image)) : null,
                'alt' => ($banner->title ?: 'Landing banner') . ' image',
                'aspect' => '16 / 9',
                'maxWidth' => 1920,
                'filePrefix' => 'landing-banner',
                'help' => 'Drag to position, pinch or scroll to zoom, then save.',
                'cropZoom' => $banner->image_crop_zoom ?? 100,
                'cropX' => $banner->image_crop_x ?? 50,
                'cropY' => $banner->image_crop_y ?? 50,
            ])
            <small style="color: #666;">Max 4MB, formats: JPG, PNG, GIF, WEBP. The cropped image is saved when you click Update Banner.</small>
        </div>

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $banner->title) }}" placeholder="Discover">
            <small style="color: #666;">Leave blank to use "Discover".</small>
        </div>

        <div class="form-group">
            <label for="subtitle">Subtitle</label>
            <textarea id="subtitle" name="subtitle" class="form-control" rows="3" placeholder="Jelajahi food court terdekat dan temukan makanan favorit Anda">{{ old('subtitle', $banner->subtitle) }}</textarea>
            <small style="color: #666;">Leave blank to show no subtitle on the banner.</small>
        </div>

        <div class="form-group">
            <label for="link_url">Button Link</label>
            <input type="url" id="link_url" name="link_url" class="form-control" value="{{ old('link_url', $banner->link_url) }}" placeholder="https://example.com/promo" maxlength="2048">
            <small style="color: #666;">Optional. Opens in a new tab. Leave blank to scroll to the food court list.</small>
        </div>

        <div class="form-group">
            <input type="hidden" name="show_button" value="0">
            <label>
                <input type="checkbox" name="show_button" value="1" {{ old('show_button', $banner->show_button) ? 'checked' : '' }}>
                Show "Lihat Semua Food Court" button
            </label>
        </div>

        <div class="form-group">
            <label for="sort_order">Display Order</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}" min="0">
            <small style="color: #666;">Lower numbers appear first in the carousel.</small>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
                Active (visible on the landing page)
            </label>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Update Banner</button>
            <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary" style="flex: 1;">Cancel</a>
        </div>
    </form>
</div>
@endsection
