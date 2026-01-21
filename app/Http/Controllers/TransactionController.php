<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('transactionDetails.product')
            ->latest()
            ->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        if($transaction->user_id != Auth::id() && !Auth::user()->isAdmin()){
            abort(403, 'Unauthorized action.');
        }
        $transaction->load('transactionDetails.product', 'user');
        if (!Auth::user()->isAdmin()) {
            return view('transactions.show', compact('transaction'));
        }   
        return view('admin.transactions.show', compact('transaction'));
    }

    //  AJAX 
    public function ajaxIndex()
    {
        try {
            if (Auth::user()->isAdmin()) {
                $transactions = Transaction::with(['user', 'transactionDetails.product'])
                    ->latest()
                    ->take(50)
                    ->get()
                    ->map(function ($transaction) {
                        return [
                            'id' => $transaction->id,
                            'user_id' => $transaction->user_id,
                            'user_name' => $transaction->user->name ?? 'Guest',
                            'user_email' => $transaction->user->email ?? '',
                            'total_price' => number_format($transaction->total_price, 2),
                            'created_at' => $transaction->created_at->format('Y-m-d H:i:s'),
                            'items_count' => $transaction->transactionDetails->count(),
                            'items' => $transaction->transactionDetails->map(function ($detail) {
                                return [
                                    'product_name' => $detail->product->name ?? 'Unknown',
                                    'quantity' => $detail->quantity,
                                    'price' => number_format($detail->price, 2),
                                    'subtotal' => number_format($detail->subtotal, 2),
                                ];
                            })
                        ];
                    });
            } else {
                $transactions = Transaction::where('user_id', Auth::id())
                    ->with('transactionDetails.product')
                    ->latest()
                    ->take(50)
                    ->get()
                    ->map(function ($transaction) {
                        return [
                            'id' => $transaction->id,
                            'total_price' => number_format($transaction->total_price, 2),
                            'created_at' => $transaction->created_at->format('Y-m-d H:i:s'),
                            'items_count' => $transaction->transactionDetails->count(),
                            'items' => $transaction->transactionDetails->map(function ($detail) {
                                return [
                                    'product_name' => $detail->product->name ?? 'Unknown',
                                    'quantity' => $detail->quantity,
                                    'price' => number_format($detail->price, 2),
                                    'subtotal' => number_format($detail->subtotal, 2),
                                ];
                            })
                        ];
                    });
            }
            
            return response()->json([
                'success' => true,
                'data' => $transactions
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }
}