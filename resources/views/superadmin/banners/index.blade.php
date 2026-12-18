@extends('layouts.superadmin')

@section('title', 'Landing Page Banner Manage - Superadmin')
@section('page-title', 'Landing Page Banner Manage')
@section('breadcrumb', 'Landing Page Banner Manage')
@section('search-placeholder', 'Search banners...')

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Landing Page Banners</h2>
        <p>Manage the promotional carousel displayed at the top of the customer landing page.</p>
    </div>

    <div class="sa-actions">
        <a href="{{ route('superadmin.banners.create') }}" class="sa-btn sa-btn-primary">
            <x-superadmin.icon name="photo" :size="18" />
            Add New Banner
        </a>
    </div>
</div>

@if($banners->count() > 0)
    <div class="sa-banner-grid">
        @foreach($banners as $banner)
            <article class="sa-banner-card" data-search-item>
                <div class="sa-banner-preview">
                    @if($banner->image)
                        <img src="{{ Storage::disk('uploads')->url($banner->image) }}" alt="{{ $banner->title ?: 'Landing banner' }}">
                    @else
                        <x-superadmin.icon name="photo" :size="42" />
                    @endif
                    <span class="sa-banner-order">Slot {{ $banner->sort_order }}</span>
                </div>

                <div class="sa-banner-body">
                    <div>
                        <h3 class="sa-banner-title">{{ $banner->title ?: 'No title' }}</h3>
                        <p class="sa-banner-subtitle">
                            {{ $banner->subtitle ?: 'No subtitle' }}
                        </p>
                    </div>

                    <div class="sa-banner-schedule">
                        <x-superadmin.icon name="Time" :size="15" />
                        <span>{{ $banner->is_active ? 'Active now - always shown' : 'Inactive - hidden from landing page' }}</span>
                    </div>

                    <div class="sa-banner-footer">
                        <form action="{{ route('superadmin.banners.toggle', $banner->id) }}" method="POST" class="sa-switch-form">
                            @csrf
                            @method('PATCH')
                            <span class="sa-switch-label">{{ $banner->is_active ? 'Active' : 'Inactive' }}</span>
                            <button
                                type="submit"
                                class="sa-switch {{ $banner->is_active ? 'is-on' : '' }}"
                                title="{{ $banner->is_active ? 'Deactivate banner' : 'Activate banner' }}"
                                aria-label="{{ $banner->is_active ? 'Deactivate banner' : 'Activate banner' }}"
                                aria-pressed="{{ $banner->is_active ? 'true' : 'false' }}"
                            ></button>
                        </form>

                        <div class="sa-row-actions">
                            <a href="{{ route('superadmin.banners.edit', $banner->id) }}" class="sa-btn sa-btn-secondary sa-btn-icon sa-btn-sm" title="Edit banner" aria-label="Edit {{ $banner->title ?: 'banner' }}">
                                <x-superadmin.icon name="edit" :size="16" />
                            </a>

                            <form action="{{ route('superadmin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sa-btn sa-btn-danger sa-btn-sm" title="Delete banner">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="sa-card">
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <x-superadmin.icon name="photo" :size="26" />
            </span>
            <strong>No banners yet</strong>
            <p>Add your first promotional banner to make the landing page more engaging.</p>
            <div style="margin-top: 16px;">
                <a href="{{ route('superadmin.banners.create') }}" class="sa-btn sa-btn-primary">
                    <x-superadmin.icon name="photo" :size="18" />
                    Add New Banner
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
