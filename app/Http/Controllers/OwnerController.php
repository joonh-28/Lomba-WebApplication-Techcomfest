<?php

namespace App\Http\Controllers;

use App\Http\Requests\Owner\StoreMerchantRequest;
use App\Http\Requests\Owner\UpdateFoodcourtRequest;
use App\Http\Requests\Owner\UpdateMerchantRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Models\AuditLog;
use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\OrderItem;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OwnerController extends Controller
{
    public function dashboard(AnalyticsService $analyticsService)
    {
        $foodcourt = $this->currentFoodcourt();

        $totalRevenue = (float) $foodcourt->orders()
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $todayRevenue = (float) $foodcourt->orders()
            ->whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $todayOrders = $foodcourt->orders()->whereDate('created_at', today())->count();
        $totalOrders = $foodcourt->orders()->count();
        $activeOrders = $foodcourt->orders()
            ->whereIn('order_status', ['pending', 'accepted', 'processing'])
            ->count();
        $activeStalls = $foodcourt->merchants()->where('is_active', true)->count();
        $totalStalls = $foodcourt->merchants()->count();
        $totalTables = (int) $foodcourt->total_tables;
        $occupiedTables = $this->occupiedTableNumbers($foodcourt)->count();
        $availableTables = max(0, $totalTables - $occupiedTables);

        $analytics = $analyticsService->weekly($foodcourt->orders()->getQuery());
        $weeklyRevenue = (float) $analytics->sum('revenue');
        $weeklyOrders = (int) $analytics->sum('orders');

        $recentOrders = $foodcourt->orders()
            ->with(['orderItems.merchant'])
            ->latest()
            ->take(6)
            ->get();

        return view('owner.dashboard', compact(
            'foodcourt',
            'totalRevenue',
            'todayRevenue',
            'todayOrders',
            'totalOrders',
            'activeOrders',
            'activeStalls',
            'totalStalls',
            'totalTables',
            'occupiedTables',
            'availableTables',
            'analytics',
            'weeklyRevenue',
            'weeklyOrders',
            'recentOrders',
        ));
    }

    public function overview()
    {
        $foodcourt = $this->currentFoodcourt();

        $totalTables = (int) $foodcourt->total_tables;
        $occupiedTableNumbers = $this->occupiedTableNumbers($foodcourt);
        $occupiedTables = $occupiedTableNumbers->count();
        $availableTables = max(0, $totalTables - $occupiedTables);
        $activeStalls = $foodcourt->merchants()->where('is_active', true)->count();
        $totalStalls = $foodcourt->merchants()->count();
        $topStalls = $this->topPerformingStalls($foodcourt);

        return view('owner.overview', compact(
            'foodcourt',
            'totalTables',
            'occupiedTableNumbers',
            'occupiedTables',
            'availableTables',
            'activeStalls',
            'totalStalls',
            'topStalls',
        ));
    }

    public function editFoodcourt()
    {
        $foodcourt = $this->currentFoodcourt();

        return view('owner.foodcourt.edit', compact('foodcourt'));
    }

    public function updateFoodcourt(UpdateFoodcourtRequest $request)
    {
        $validated = $request->validated();

        $foodcourt = $this->currentFoodcourt();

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

        $this->applyImageUpload(
            $request,
            $foodcourtData,
            'banner_image',
            'banner_image_original',
            'banners',
            $foodcourt->banner_image,
            $foodcourt->banner_image_original,
        );

        $foodcourt->update($foodcourtData);

        return redirect()->route('owner.foodcourt.edit')
            ->with('success', 'Food court information updated successfully!');
    }

    public function editPassword()
    {
        $foodcourt = $this->currentFoodcourt();

        return view('owner.account.password', compact('foodcourt'));
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $validated = $request->validated();

        Auth::user()->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return redirect()->route('owner.account.password.edit')
            ->with('password_success', 'Your password has been changed successfully.');
    }

    public function merchantsIndex(Request $request)
    {
        $foodcourt = $this->currentFoodcourt();

        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status', 'all');
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'all';

        $query = $foodcourt->merchants()
            ->with(['users' => fn ($query) => $query->orderBy('id')])
            ->withCount(['menuItems', 'users']);

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        $stalls = $query->orderByDesc('is_active')->orderBy('name')->get();
        $todayOrdersByMerchant = $this->todayOrdersByMerchant($foodcourt);

        $summary = [
            'stalls' => $foodcourt->merchants()->count(),
            'active_stalls' => $foodcourt->merchants()->where('is_active', true)->count(),
            'menu_items' => $foodcourt->merchants()->withCount('menuItems')->get()->sum('menu_items_count'),
            'orders_today' => $todayOrdersByMerchant->sum(),
        ];

        $drawerMode = null;
        $editStall = null;
        $editId = (int) ($request->query('edit') ?? old('merchant_id'));

        if ($request->boolean('create') || old('form_context') === 'create') {
            $drawerMode = 'create';
        } elseif ($editId > 0) {
            $editStall = $foodcourt->merchants()->with('users')->find($editId);

            if ($editStall) {
                $drawerMode = 'edit';
            }
        }

        $filterBase = array_filter([
            'q' => $search,
            'status' => $status !== 'all' ? $status : null,
        ], fn ($value) => $value !== null && $value !== '');

        $closeDrawerUrl = route('owner.merchants.index', $filterBase);

        return view('owner.merchants.index', compact(
            'foodcourt',
            'stalls',
            'todayOrdersByMerchant',
            'search',
            'status',
            'summary',
            'drawerMode',
            'editStall',
            'filterBase',
            'closeDrawerUrl',
        ));
    }

    public function merchantsCreate()
    {
        return redirect()->route('owner.merchants.index', ['create' => 1]);
    }

    public function merchantsStore(StoreMerchantRequest $request)
    {
        $validated = $request->validated();

        $foodcourt = $this->currentFoodcourt();

        $merchantData = [
            'foodcourt_id' => $foodcourt->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('logo')) {
            $merchantData['logo'] = $request->file('logo')->store('merchants', 'uploads');
        }

        $merchant = Merchant::create($merchantData);

        $user = User::create([
            'name' => $validated['user_name'],
            'email' => $validated['user_email'],
            'password' => Hash::make($validated['user_password']),
        ]);
        $user->role = 'merchant';
        $user->merchant_id = $merchant->id;
        $user->foodcourt_id = $foodcourt->id;
        $user->save();

        AuditLog::record('user.created', $user, [
            'email' => $user->email,
            'role' => $user->role,
            'merchant_id' => $merchant->id,
            'foodcourt_id' => $foodcourt->id,
        ]);

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Food stall created successfully!');
    }

    public function merchantsEdit($id)
    {
        return redirect()->route('owner.merchants.index', ['edit' => $id]);
    }

    public function merchantsUpdate(UpdateMerchantRequest $request, $id)
    {
        $foodcourt = $this->currentFoodcourt();
        $merchant = $foodcourt->merchants()->with('users')->findOrFail($id);
        $manager = $merchant->users->sortBy('id')->first();

        $validated = $request->validated();

        if ($manager) {
            $emailChanged = $manager->email !== $validated['user_email'];
            $passwordChanged = filled($validated['user_password'] ?? null);

            $manager->name = $validated['user_name'];
            $manager->email = $validated['user_email'];

            if ($passwordChanged) {
                $manager->password = Hash::make($validated['user_password']);
            }

            $manager->save();

            if ($emailChanged || $passwordChanged) {
                AuditLog::record('user.credentials_updated', $manager, [
                    'email' => $manager->email,
                    'email_changed' => $emailChanged,
                    'password_changed' => $passwordChanged,
                ]);
            }
        } else {
            $newUser = User::create([
                'name' => $validated['user_name'],
                'email' => $validated['user_email'],
                'password' => Hash::make($validated['user_password']),
            ]);
            $newUser->role = 'merchant';
            $newUser->merchant_id = $merchant->id;
            $newUser->foodcourt_id = $foodcourt->id;
            $newUser->save();
        }

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Food stall updated successfully!');
    }

    public function merchantsToggle($id)
    {
        $merchant = $this->currentFoodcourt()->merchants()->findOrFail($id);
        $merchant->update(['is_active' => ! $merchant->is_active]);

        return back()->with('success', $merchant->is_active
            ? 'Food stall activated successfully!'
            : 'Food stall deactivated successfully!');
    }

    public function merchantsDestroy($id)
    {
        $merchant = $this->currentFoodcourt()->merchants()->findOrFail($id);

        $this->deleteImageFiles($merchant->logo, $merchant->logo_original);

        $merchant->delete();

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Food stall deleted successfully!');
    }

    private function currentFoodcourt(): Foodcourt
    {
        $foodcourt = Auth::user()->foodcourt;

        abort_if(! $foodcourt, 404);

        return $foodcourt;
    }

    private function occupiedTableNumbers(Foodcourt $foodcourt): Collection
    {
        return $foodcourt->orders()
            ->whereIn('order_status', ['pending', 'accepted', 'processing'])
            ->whereDate('created_at', today())
            ->whereNotNull('table_number')
            ->distinct()
            ->pluck('table_number');
    }

    private function todayOrdersByMerchant(Foodcourt $foodcourt): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.foodcourt_id', $foodcourt->id)
            ->whereDate('orders.created_at', today())
            ->groupBy('order_items.merchant_id')
            ->selectRaw('order_items.merchant_id as merchant_id, count(distinct order_items.order_id) as orders_count')
            ->pluck('orders_count', 'merchant_id');
    }

    private function topPerformingStalls(Foodcourt $foodcourt, int $limit = 5): Collection
    {
        $stalls = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('merchants', 'merchants.id', '=', 'order_items.merchant_id')
            ->where('orders.foodcourt_id', $foodcourt->id)
            ->where('orders.payment_status', 'paid')
            ->where('orders.created_at', '>=', today()->subDays(6)->startOfDay())
            ->groupBy('merchants.id', 'merchants.name', 'merchants.logo')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->selectRaw('merchants.id, merchants.name, merchants.logo, coalesce(sum(order_items.subtotal), 0) as revenue, count(distinct order_items.order_id) as orders_count')
            ->get();

        if ($stalls->isNotEmpty()) {
            return $stalls;
        }

        return $foodcourt->merchants()
            ->orderBy('name')
            ->take($limit)
            ->get()
            ->map(fn (Merchant $merchant) => (object) [
                'id' => $merchant->id,
                'name' => $merchant->name,
                'logo' => $merchant->logo,
                'revenue' => 0,
                'orders_count' => 0,
            ]);
    }
}
