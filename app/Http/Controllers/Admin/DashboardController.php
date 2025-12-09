<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderStatusTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $orderStatusService;

    public function __construct(OrderStatusTrackingService $orderStatusService)
    {
        $this->orderStatusService = $orderStatusService;
    }

    public function index()
    {
        // Get basic statistics
        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_users' => User::count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
        ];

        // Get detailed order statistics using the service
        $orderStats = $this->orderStatusService->getOrderStatistics();
        
        // Get recent orders
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get low stock products
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->where('is_active', true)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // Get monthly revenue data (last 6 months)
        $monthlyRevenue = $this->getMonthlyRevenue();
        
        // Get top selling products
        $topProducts = $this->getTopSellingProducts();

        return view('admin.dashboard', compact(
            'stats', 
            'orderStats', 
            'recentOrders', 
            'lowStockProducts', 
            'monthlyRevenue', 
            'topProducts'
        ));
    }

    /**
     * Get monthly revenue for the last 6 months
     */
    private function getMonthlyRevenue()
    {
        $revenue = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');
            $monthStart = $date->startOfMonth();
            $monthEnd = $date->endOfMonth();
            
            $monthRevenue = Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total');
            
            $revenue[] = [
                'month' => $monthName,
                'revenue' => $monthRevenue
            ];
        }
        
        return $revenue;
    }

    /**
     * Get top selling products
     */
    private function getTopSellingProducts()
    {
        return Product::withCount(['orderItems as total_sold' => function ($query) {
                $query->select(DB::raw('SUM(quantity)'));
            }])
            ->where('is_active', true)
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();
    }
}