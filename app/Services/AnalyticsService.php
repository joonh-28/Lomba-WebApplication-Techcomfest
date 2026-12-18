<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class AnalyticsService
{
    /**
     * @param  Builder<Order>  $orders
     * @return Collection<int, array{label: string, date: string, orders: int, revenue: float, revenue_height: float, orders_height: float}>
     */
    public function weekly(Builder $orders): Collection
    {
        $rows = $orders
            ->where('created_at', '>=', today()->subDays(6)->startOfDay())
            ->groupByRaw('DATE(created_at)')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total_orders, SUM(CASE WHEN payment_status = ? THEN total_amount ELSE 0 END) as total_revenue', ['paid'])
            ->get()
            ->keyBy('date');

        $analytics = collect(range(6, 0))->map(function (int $daysAgo) use ($rows) {
            $date = today()->subDays($daysAgo);
            $row = $rows->get($date->toDateString());

            return [
                'label' => $date->format('D'),
                'date' => $date->format('d M'),
                'orders' => (int) ($row->total_orders ?? 0),
                'revenue' => (float) ($row->total_revenue ?? 0),
            ];
        });

        $revenueMax = max(1, $analytics->max('revenue'));
        $ordersMax = max(1, $analytics->max('orders'));

        return $analytics->map(fn (array $point) => [
            ...$point,
            'revenue_height' => $point['revenue'] > 0 ? max(6, ($point['revenue'] / $revenueMax) * 100) : 0,
            'orders_height' => $point['orders'] > 0 ? max(6, ($point['orders'] / $ordersMax) * 100) : 0,
        ]);
    }
}
