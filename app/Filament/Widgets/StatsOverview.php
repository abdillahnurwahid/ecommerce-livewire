<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalRevenue = Order::whereIn('status', ['completed'])->sum('total_amount');
        
        $pendingOrders = Order::where('status', 'pending')->count();
        
        $totalProducts = Product::where('is_active', true)->count();
        
        $totalCustomers = User::count();
        
        $ordersThisMonth = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        $revenueThisMonth = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->whereIn('status', ['completed'])
            ->sum('total_amount');

        return [
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Total dari pesanan selesai')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success')
                ->chart([7000000, 8000000, 7500000, 9000000, 8500000, 10000000, $totalRevenue]),
            
            Stat::make('Pesanan Pending', $pendingOrders)
                ->description('Menunggu konfirmasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Produk Aktif', $totalProducts)
                ->description('Tersedia untuk dijual')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),
            
            Stat::make('Total Pelanggan', $totalCustomers)
                ->description('Pengguna terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
            
            Stat::make('Pesanan Bulan Ini', $ordersThisMonth)
                ->description('Periode: ' . now()->format('F Y'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),
            
            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($revenueThisMonth, 0, ',', '.'))
                ->description('Periode: ' . now()->format('F Y'))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}