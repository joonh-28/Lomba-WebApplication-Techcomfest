<?php

namespace App\Http\Controllers;

use App\Http\Requests\Superadmin\StoreBannerRequest;
use App\Http\Requests\Superadmin\StoreFoodcourtRequest;
use App\Http\Requests\Superadmin\UpdateBannerRequest;
use App\Http\Requests\Superadmin\UpdateFoodcourtRequest;
use App\Models\AuditLog;
use App\Models\Banner;
use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperadminController extends Controller
{
    public function dashboard(AnalyticsService $analyticsService)
    {
        $totalFoodcourts = Foodcourt::count();
        $totalRestaurants = Merchant::count();
        $totalOrders = Order::count();
        $totalRevenue = (float) Order::where('payment_status', 'paid')->sum('total_amount');
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = (float) Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $totalBanners = Banner::count();
        $activeBanners = Banner::where('is_active', true)->count();

        $analytics = $analyticsService->weekly(Order::query());
        $weeklyOrders = (int) $analytics->sum('orders');
        $weeklyRevenue = (float) $analytics->sum('revenue');

        $recentFoodcourts = Foodcourt::withCount(['merchants', 'orders'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('superadmin.dashboard', compact(
            'totalFoodcourts',
            'totalRestaurants',
            'totalOrders',
            'totalRevenue',
            'todayOrders',
            'todayRevenue',
            'totalBanners',
            'activeBanners',
            'analytics',
            'weeklyOrders',
            'weeklyRevenue',
            'recentFoodcourts',
        ));
    }

    public function bannersIndex()
    {
        $banners = Banner::orderBy('sort_order')->orderBy('id')->get();

        return view('superadmin.banners.index', compact('banners'));
    }

    public function bannersCreate()
    {
        return view('superadmin.banners.create');
    }

    public function bannersStore(StoreBannerRequest $request)
    {
        $validated = $request->validated();

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload($request, $validated, 'image', 'image_original', 'landing-banners');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['show_button'] = $request->boolean('show_button');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Banner::create($validated);

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Banner added successfully!');
    }

    public function bannersEdit($id)
    {
        $banner = Banner::findOrFail($id);

        return view('superadmin.banners.edit', compact('banner'));
    }

    public function bannersUpdate(UpdateBannerRequest $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validated();

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload(
            $request,
            $validated,
            'image',
            'image_original',
            'landing-banners',
            $banner->image,
            $banner->image_original,
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['show_button'] = $request->boolean('show_button');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $banner->update($validated);

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Banner updated successfully!');
    }

    public function bannersToggle($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', $banner->is_active
            ? 'Banner activated successfully!'
            : 'Banner deactivated successfully!');
    }

    public function bannersDestroy($id)
    {
        $banner = Banner::findOrFail($id);

        $this->deleteImageFiles($banner->image, $banner->image_original);

        $banner->delete();

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Banner deleted successfully!');
    }

    public function foodcourtsIndex(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $location = trim((string) $request->query('location'));
        $status = (string) $request->query('status', 'all');
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'all';

        $query = Foodcourt::query()
            ->with(['owners' => fn ($query) => $query->orderBy('id')])
            ->withCount('merchants');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('owners', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($location !== '') {
            $query->where('location', $location);
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        $foodcourts = $query->latest()->get();
        $locations = Foodcourt::query()
            ->select('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        $summary = [
            'foodcourts' => Foodcourt::count(),
            'active_restaurants' => Merchant::where('is_active', true)->count(),
            'total_tables' => (int) Foodcourt::sum('total_tables'),
        ];

        $drawerMode = null;
        $editFoodcourt = null;
        $editId = (int) ($request->query('edit') ?? old('foodcourt_id'));

        if ($request->boolean('create') || old('form_context') === 'create') {
            $drawerMode = 'create';
        } elseif ($editId > 0) {
            $editFoodcourt = Foodcourt::with(['owners' => fn ($query) => $query->orderBy('id')])
                ->find($editId);

            if ($editFoodcourt) {
                $drawerMode = 'edit';
            }
        }

        return view('superadmin.foodcourts.index', compact(
            'foodcourts',
            'locations',
            'search',
            'location',
            'status',
            'summary',
            'drawerMode',
            'editFoodcourt',
        ));
    }

    public function foodcourtsCreate()
    {
        return redirect()->route('superadmin.foodcourts.index', ['create' => 1]);
    }

    public function foodcourtsStore(StoreFoodcourtRequest $request)
    {
        $validated = $request->validated();

        $foodcourtData = [
            'name' => $validated['name'],
            'location' => $validated['location'],
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
            'open_time' => $validated['open_time'] ?? null,
            'close_time' => $validated['close_time'] ?? null,
            'total_tables' => $validated['total_tables'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        foreach (['banner_image_crop_zoom', 'banner_image_crop_x', 'banner_image_crop_y'] as $field) {
            if (array_key_exists($field, $validated)) {
                $foodcourtData[$field] = $validated[$field];
            }
        }

        $this->applyImageUpload($request, $foodcourtData, 'banner_image', 'banner_image_original', 'banners');

        $foodcourt = Foodcourt::create($foodcourtData);

        $owner = User::create([
            'name' => $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => Hash::make($validated['owner_password']),
        ]);
        $owner->role = 'owner';
        $owner->foodcourt_id = $foodcourt->id;
        $owner->save();

        AuditLog::record('user.created', $owner, [
            'email' => $owner->email,
            'role' => $owner->role,
            'foodcourt_id' => $foodcourt->id,
        ]);

        return redirect()->route('superadmin.foodcourts.index')
            ->with('success', 'Food court created successfully!');
    }

    public function foodcourtsEdit($id)
    {
        $foodcourt = Foodcourt::with(['owners', 'merchants.users'])->findOrFail($id);

        return view('superadmin.foodcourts.edit', compact('foodcourt'));
    }

    public function foodcourtsUpdate(UpdateFoodcourtRequest $request, $id)
    {
        $foodcourt = Foodcourt::with(['owners', 'merchants.users'])->findOrFail($id);

        if ($request->input('form_context') === 'edit') {
            $owner = $foodcourt->owners->sortBy('id')->first();

            $validated = $request->validated();

            $foodcourtData = [
                'name' => $validated['name'],
                'location' => $validated['location'],
                'address' => $validated['address'] ?? null,
                'description' => $validated['description'] ?? null,
                'open_time' => $validated['open_time'] ?? null,
                'close_time' => $validated['close_time'] ?? null,
                'total_tables' => $validated['total_tables'] ?? 0,
                'is_active' => $request->boolean('is_active'),
            ];

            foreach (['banner_image_crop_zoom', 'banner_image_crop_x', 'banner_image_crop_y'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $foodcourtData[$field] = $validated[$field];
                }
            }

            if ($request->hasFile('banner_image') && ! $request->has('banner_image_crop_zoom')) {
                $this->deleteImageFiles($foodcourt->banner_image, $foodcourt->banner_image_original);
                $foodcourtData['banner_image'] = $request->file('banner_image')->store('banners', 'uploads');
                $foodcourtData['banner_image_original'] = null;
                $foodcourtData['banner_image_crop_zoom'] = null;
                $foodcourtData['banner_image_crop_x'] = null;
                $foodcourtData['banner_image_crop_y'] = null;
            } else {
                $this->applyImageUpload(
                    $request,
                    $foodcourtData,
                    'banner_image',
                    'banner_image_original',
                    'banners',
                    $foodcourt->banner_image,
                    $foodcourt->banner_image_original,
                );
            }

            $foodcourt->update($foodcourtData);

            if ($owner) {
                $emailChanged = $owner->email !== $validated['owner_email'];
                $passwordChanged = filled($validated['owner_password'] ?? null);

                $owner->name = $validated['owner_name'];
                $owner->email = $validated['owner_email'];

                if ($passwordChanged) {
                    $owner->password = Hash::make($validated['owner_password']);
                }

                $owner->save();

                if ($emailChanged || $passwordChanged) {
                    AuditLog::record('user.credentials_updated', $owner, [
                        'email' => $owner->email,
                        'email_changed' => $emailChanged,
                        'password_changed' => $passwordChanged,
                    ]);
                }
            } else {
                $newOwner = User::create([
                    'name' => $validated['owner_name'],
                    'email' => $validated['owner_email'],
                    'password' => Hash::make($validated['owner_password']),
                ]);
                $newOwner->role = 'owner';
                $newOwner->foodcourt_id = $foodcourt->id;
                $newOwner->save();
            }

            return redirect()->route('superadmin.foodcourts.index')
                ->with('success', 'Food court updated successfully!');
        }

        $validated = $request->validated();

        $merchantUsers = $foodcourt->merchants->flatMap(fn ($merchant) => $merchant->users);

        foreach ($foodcourt->owners as $owner) {
            if (! isset($validated['owners'][$owner->id])) {
                continue;
            }

            $credentials = $validated['owners'][$owner->id];
            $emailChanged = $owner->email !== $credentials['email'];
            $passwordChanged = filled($credentials['password'] ?? null);

            $owner->email = $credentials['email'];

            if ($passwordChanged) {
                $owner->password = Hash::make($credentials['password']);
            }

            $owner->save();

            if ($emailChanged || $passwordChanged) {
                AuditLog::record('user.credentials_updated', $owner, [
                    'email' => $owner->email,
                    'email_changed' => $emailChanged,
                    'password_changed' => $passwordChanged,
                ]);
            }
        }

        foreach ($merchantUsers as $user) {
            if (! isset($validated['merchant_users'][$user->id])) {
                continue;
            }

            $credentials = $validated['merchant_users'][$user->id];
            $emailChanged = $user->email !== $credentials['email'];
            $passwordChanged = filled($credentials['password'] ?? null);

            $user->email = $credentials['email'];

            if ($passwordChanged) {
                $user->password = Hash::make($credentials['password']);
            }

            $user->save();

            if ($emailChanged || $passwordChanged) {
                AuditLog::record('user.credentials_updated', $user, [
                    'email' => $user->email,
                    'email_changed' => $emailChanged,
                    'password_changed' => $passwordChanged,
                ]);
            }
        }

        return redirect()->route('superadmin.foodcourts.edit', $foodcourt->id)
            ->with('success', 'Account credentials updated successfully!');
    }

    public function foodcourtsToggle($id)
    {
        $foodcourt = Foodcourt::findOrFail($id);
        $foodcourt->update(['is_active' => ! $foodcourt->is_active]);

        return back()->with('success', $foodcourt->is_active
            ? 'Food court activated successfully!'
            : 'Food court deactivated successfully!');
    }

    public function foodcourtsDestroy($id)
    {
        $foodcourt = Foodcourt::findOrFail($id);

        $this->deleteImageFiles($foodcourt->banner_image, $foodcourt->banner_image_original);

        $foodcourt->delete();

        return redirect()->route('superadmin.foodcourts.index')
            ->with('success', 'Foodcourt deleted successfully!');
    }
}
