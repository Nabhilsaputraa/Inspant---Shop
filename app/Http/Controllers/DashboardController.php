<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }
    
    public function index()
    {
        // Data statistik
        $todayOmset = Transaction::whereDate('created_at', today())->sum('total_price') ?? 0;
        $monthOmset = Transaction::whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('total_price') ?? 0;
        $yearOmset = Transaction::whereYear('created_at', date('Y'))->sum('total_price') ?? 0;

        // Produk terlaris
        $bestSelling = TransactionDetail::select(
            'product_id',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('(SELECT name FROM products WHERE id = transaction_details.product_id) as product_name'),
            DB::raw('(SELECT price FROM products WHERE id = transaction_details.product_id) as price')
        )
        ->groupBy('product_id')
        ->orderByDesc('total_qty')
        ->limit(10)
        ->get();

        return view('admin.dashboard', compact(
            'todayOmset',
            'monthOmset',
            'yearOmset',
            'bestSelling'
        ));
    }
}