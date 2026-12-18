<?php

namespace App\Http\Controllers;

use App\Http\Requests\Merchant\MenuItemRequest;
use App\Http\Requests\Merchant\ToggleMenuAvailabilityRequest;
use App\Http\Requests\Merchant\ToggleStatusRequest;
use App\Http\Requests\Merchant\UpdateAccountInfoRequest;
use App\Http\Requests\Merchant\UpdateAccountRequest;
use App\Http\Requests\Merchant\UpdateOrderBulkStatusRequest;
use App\Http\Requests\Merchant\UpdateOrderStatusRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MerchantController extends Controller
{
    public function dashboard()
    {
        $merchant = Auth::user()->merchant;

        $paidItems = fn () => OrderItem::where('merchant_id', $merchant->id)
            ->whereHas('order', fn ($query) => $query->where('payment_status', 'paid')
                ->where('order_status', '!=', 'cancelled'));

        $balance = $paidItems()->sum('subtotal');

        $todayOrders = $paidItems()
            ->whereHas('order', fn ($query) => $query->whereDate('created_at', today()))
            ->distinct('order_id')
            ->count('order_id');

        $todayRevenue = $paidItems()
            ->whereHas('order', fn ($query) => $query->whereDate('created_at', today()))
            ->sum('subtotal');

        $recentOrders = Order::whereHas('orderItems', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->where('payment_status', 'paid')
            ->with(['orderItems' => fn ($query) => $query->where('merchant_id', $merchant->id)->orderBy('id')])
            ->whereDate('created_at', today())
            ->where('order_status', '!=', 'cancelled')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $activeOrders = OrderItem::where('merchant_id', $merchant->id)
            ->whereIn('status', ['pending', 'accepted', 'processing'])
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today())
                    ->where('payment_status', 'paid')
                    ->where('order_status', '!=', 'cancelled');
            })
            ->distinct('order_id')
            ->count('order_id');

        return view('merchant.dashboard', compact('merchant', 'balance', 'todayOrders', 'todayRevenue', 'recentOrders', 'activeOrders'));
    }

    public function orders(Request $request)
    {
        $merchant = Auth::user()->merchant;
        $status = $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->where('payment_status', 'paid')
            ->whereHas('orderItems', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->with(['orderItems' => fn ($query) => $query->where('merchant_id', $merchant->id)->orderBy('id')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', '%'.$search.'%')
                        ->orWhere('customer_name', 'like', '%'.$search.'%')
                        ->orWhere('table_number', 'like', '%'.$search.'%');
                });
            })
            ->when($status === 'cancelled', fn ($query) => $query->where('order_status', 'cancelled'))
            ->when($status === 'pending', fn ($query) => $query->where('order_status', '!=', 'cancelled')
                ->whereHas('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->where('status', 'pending')))
            ->when($status === 'preparing', fn ($query) => $query->where('order_status', '!=', 'cancelled')
                ->whereHas('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->whereIn('status', ['accepted', 'processing'])))
            ->when($status === 'completed', fn ($query) => $query->where('order_status', '!=', 'cancelled')
                ->whereHas('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->where('status', 'completed'))
                ->whereDoesntHave('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->where('status', '!=', 'completed')))
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('merchant.orders', compact('orders', 'status', 'search'));
    }

    public function updateOrderStatus(UpdateOrderStatusRequest $request, $orderItemId)
    {
        $validated = $request->validated();

        $orderItem = OrderItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($orderItemId);

        if ($orderItem->order->order_status === 'cancelled') {
            return back()->withErrors(['status' => 'Pesanan sudah dibatalkan.']);
        }

        $orderItem->update(['status' => $validated['status']]);
        $orderItem->order->syncOrderStatus();

        return back()->with('success', 'Order status updated successfully!');
    }

    public function cancelOrder($orderId)
    {
        $merchantId = Auth::user()->merchant_id;

        $order = DB::transaction(function () use ($orderId, $merchantId) {
            $order = Order::whereKey($orderId)
                ->whereHas('orderItems', fn ($query) => $query->where('merchant_id', $merchantId))
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($order->order_status, ['pending', 'accepted'], true)) {
                return null;
            }

            if ($order->orderItems()->whereIn('status', ['processing', 'completed'])->exists()) {
                return null;
            }

            $order->update(['order_status' => 'cancelled']);

            return $order;
        });

        if (! $order) {
            return back()->withErrors(['order' => 'Pesanan tidak dapat dibatalkan karena sudah diproses.']);
        }

        return back()->with('success', 'Order cancelled successfully!');
    }

    public function updateOrderBulkStatus(UpdateOrderBulkStatusRequest $request, $orderId)
    {
        $validated = $request->validated();

        $query = OrderItem::where('merchant_id', Auth::user()->merchant_id)
            ->where('order_id', $orderId)
            ->whereHas('order', fn ($orderQuery) => $orderQuery->where('order_status', '!=', 'cancelled'));

        match ($validated['status']) {
            'accepted' => $query->where('status', 'pending'),
            'processing' => $query->where('status', 'accepted'),
            'completed' => $query->where('status', 'processing'),
        };

        $query->update(['status' => $validated['status']]);

        // Sync order status after bulk update
        $order = Order::whereKey($orderId)
            ->whereHas('orderItems', fn ($query) => $query->where('merchant_id', Auth::user()->merchant_id))
            ->first();
        if ($order) {
            $order->syncOrderStatus();
        }

        return back()->with('success', 'Order status updated successfully!');
    }

    public function toggleStatus(ToggleStatusRequest $request)
    {
        $merchant = Auth::user()->merchant;

        $validated = $request->validated();

        $merchant->update(['is_active' => $validated['is_active']]);

        return back()->with('success', $merchant->is_active ? 'Foodstall is now open.' : 'Foodstall is now closed.');
    }

    public function menuIndex(Request $request)
    {
        $merchant = Auth::user()->merchant;
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');

        $menuItems = MenuItem::where('merchant_id', $merchant->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = ['makanan', 'minuman', 'snack', 'dessert'];

        return view('merchant.menu.index', compact('menuItems', 'categories', 'search', 'category'));
    }

    public function menuCreate()
    {
        return redirect()->route('merchant.menu.index', ['create' => 1]);
    }

    public function menuStore(MenuItemRequest $request)
    {
        $validated = $request->validated();

        $validated['merchant_id'] = Auth::user()->merchant_id;

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload($request, $validated, 'image', 'image_original', 'menu-items');

        MenuItem::create($validated);

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item created successfully!');
    }

    public function menuEdit($id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        return redirect()->route('merchant.menu.index', ['edit' => $menuItem->id]);
    }

    public function menuUpdate(MenuItemRequest $request, $id)
    {
        $validated = $request->validated();

        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload(
            $request,
            $validated,
            'image',
            'image_original',
            'menu-items',
            $menuItem->image,
            $menuItem->image_original,
        );

        $menuItem->update($validated);

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item updated successfully!');
    }

    public function menuDestroy($id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        $this->deleteImageFiles($menuItem->image, $menuItem->image_original);

        $menuItem->delete();

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item deleted successfully!');
    }

    public function account()
    {
        $merchant = Auth::user()->merchant;

        return view('merchant.account', compact('merchant'));
    }

    public function accountInfo()
    {
        $merchant = Auth::user()->merchant;

        return view('merchant.account', compact('merchant'));
    }

    public function updateAccountInfo(UpdateAccountInfoRequest $request)
    {
        $merchant = Auth::user()->merchant;

        $validated = $request->validated();

        $merchantData = [
            'name' => $validated['merchant_name'],
            'description' => $validated['merchant_description'] ?? null,
            'location' => $validated['location'] ?? null,
            'booth_number' => $validated['booth_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'open_time' => $validated['open_time'] ?? null,
            'close_time' => $validated['close_time'] ?? null,
        ];

        if ($request->has('is_active')) {
            $merchantData['is_active'] = $request->boolean('is_active');
        }

        if (! empty($validated['logo_position'])) {
            $merchantData['logo_position'] = $validated['logo_position'];
        }

        if (! empty($validated['logo_zoom'])) {
            $merchantData['logo_zoom'] = $validated['logo_zoom'];
        }

        if (! empty($validated['logo_offset'])) {
            $merchantData['logo_offset'] = $validated['logo_offset'];
        }

        if ($request->hasFile('merchant_logo')) {
            if ($merchant->logo) {
                Storage::disk('uploads')->delete($merchant->logo);
            }
            $merchantData['logo'] = $request->file('merchant_logo')->store('merchant-logos', 'uploads');
        }

        $merchant->update($merchantData);

        return back()->with('success', 'Foodstall information updated successfully!');
    }

    public function accountPassword()
    {
        return view('merchant.account');
    }

    public function toggleMenuAvailability(ToggleMenuAvailabilityRequest $request, $id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        $validated = $request->validated();

        $menuItem->update(['is_available' => $validated['is_available']]);

        return response()->json([
            'success' => true,
            'message' => 'Availability updated successfully',
            'is_available' => $menuItem->is_available,
        ]);
    }

    public function updateAccount(UpdateAccountRequest $request)
    {
        $merchant = Auth::user()->merchant;
        $user = Auth::user();

        $validated = $request->validated();

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $merchantData = [];

        if (! empty($validated['merchant_name'])) {
            $merchantData['name'] = $validated['merchant_name'];
            $merchantData['description'] = $validated['merchant_description'] ?? null;
        }

        if (! empty($validated['logo_position'])) {
            $merchantData['logo_position'] = $validated['logo_position'];
        }

        if (! empty($validated['logo_zoom'])) {
            $merchantData['logo_zoom'] = $validated['logo_zoom'];
        }

        if (! empty($validated['logo_offset'])) {
            $merchantData['logo_offset'] = $validated['logo_offset'];
        }

        foreach (['logo_crop_zoom', 'logo_crop_x', 'logo_crop_y'] as $field) {
            if (array_key_exists($field, $validated)) {
                $merchantData[$field] = $validated[$field];
            }
        }

        $this->applyImageUpload(
            $request,
            $merchantData,
            'merchant_logo',
            'logo_original',
            'merchant-logos',
            $merchant->logo,
            $merchant->logo_original,
        );

        $merchant->update($merchantData);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $user = Auth::user();

        $validated = $request->validated();

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('password_success', 'Your password has been changed successfully.');
    }
}
