<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Colour of each status in the doughnut chart */
    private const STATUS_CHART_COLORS = [
        Order::STATUS_PENDING => '#f59e0b',
        Order::STATUS_CONFIRMED => '#0ea5e9',
        Order::STATUS_PREPARING => '#17a35e',
        Order::STATUS_OUT_FOR_DELIVERY => '#6b7280',
        Order::STATUS_COMPLETED => '#0b5d34',
        Order::STATUS_CANCELLED => '#dc2626',
    ];

    public function index(): View
    {
        // Orders in each status
        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byStatus = [];
        foreach (Order::STATUSES as $key => $label) {
            $byStatus[$key] = (int) ($statusCounts[$key] ?? 0);
        }

        // Cancelled orders never count as sales
        $notCancelled = fn ($query) => $query->where('status', '<>', Order::STATUS_CANCELLED);

        $stats = [
            'orders' => array_sum($byStatus),
            'by_status' => $byStatus,
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'out_of_stock' => Product::where('is_active', true)->where('stock', '<=', 0)->count(),
            'sales' => (float) $notCancelled(Order::query())->sum('total'),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'today_sales' => (float) $notCancelled(Order::whereDate('created_at', today()))->sum('total'),
            'month_sales' => (float) $notCancelled(Order::where('created_at', '>=', now()->startOfMonth()))->sum('total'),
        ];

        // Best sellers (by quantity), cancelled orders left out
        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '<>', Order::STATUS_CANCELLED)
            ->selectRaw('order_items.product_name as name, SUM(order_items.quantity) as qty, SUM(order_items.subtotal) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        $charts = [
            'ranges' => [
                '7d' => $this->dailySeries(7),
                '30d' => $this->dailySeries(30),
                '12m' => $this->monthlySeries(),
            ],
            'status' => [
                'labels' => array_values(Order::STATUSES),
                'values' => array_values($byStatus),
                'colors' => array_map(fn ($key) => self::STATUS_CHART_COLORS[$key], array_keys(Order::STATUSES)),
            ],
            'top' => [
                'labels' => $topProducts->pluck('name')->all(),
                'values' => $topProducts->pluck('qty')->map(fn ($qty) => (int) $qty)->all(),
            ],
        ];

        $recentOrders = Order::query()->latest('id')->limit(8)->get();

        $lowStock = Product::query()
            ->where('is_active', true)
            ->where('stock', '<=', Product::LOW_STOCK_LIMIT)
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(6)
            ->get(['id', 'name', 'slug', 'stock']);

        return view('admin.dashboard', compact('stats', 'charts', 'topProducts', 'recentOrders', 'lowStock'));
    }

    /** Sales and number of orders for each of the last $days days (empty days = 0). */
    private function dailySeries(int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = Order::query()
            ->where('created_at', '>=', $start)
            ->selectRaw("DATE(created_at) as day, COUNT(*) as orders, SUM(CASE WHEN status <> 'cancelled' THEN total ELSE 0 END) as sales")
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        $labels = $sales = $orders = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $row = $rows->get($date->toDateString());

            $labels[] = $date->format('d M');
            $sales[] = (float) ($row->sales ?? 0);
            $orders[] = (int) ($row->orders ?? 0);
        }

        return compact('labels', 'sales', 'orders');
    }

    /** Sales and number of orders for each of the last 12 months. */
    private function monthlySeries(): array
    {
        $start = now()->startOfMonth()->subMonths(11);

        $rows = Order::query()
            ->where('created_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as orders, SUM(CASE WHEN status <> 'cancelled' THEN total ELSE 0 END) as sales")
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $labels = $sales = $orders = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i);
            $row = $rows->get($month->format('Y-m'));

            $labels[] = $month->format('M Y');
            $sales[] = (float) ($row->sales ?? 0);
            $orders[] = (int) ($row->orders ?? 0);
        }

        return compact('labels', 'sales', 'orders');
    }
}