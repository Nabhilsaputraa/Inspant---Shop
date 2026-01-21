<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->get();
        $categories = \App\Models\Category::all();

        return view('store.index', compact('products', 'categories'));
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $quantity = $item['quantity'] ?? 1;
                $subtotal = $product->price * $quantity;
                $total += $subtotal;
                
                $cartItems[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'stock' => $product->stock,
                ];
            }
        }
        
        return view('store.cart', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request, $productId)
    {
        try {
            $product = Product::findOrFail($productId);
            
            $request->validate([
                'quantity' => 'nullable|integer|min:1'
            ]);

            $quantity = $request->input('quantity', 1);
            
            if ($product->stock < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock. Available: ' . $product->stock
                ], 422);
            }

            $cart = session()->get('cart', []);

            if (!isset($cart[$productId])) {
                $cart[$productId] = [
                    'quantity' => $quantity
                ];
            } else {
                $newQuantity = $cart[$productId]['quantity'] + $quantity;
                
                if ($newQuantity > $product->stock) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot add more than available stock. Available: ' . $product->stock
                    ], 422);
                }
                
                $cart[$productId]['quantity'] = $newQuantity;
            }

            session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'count' => $this->countCartItems($cart),
                'message' => 'Added to cart successfully!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateCart(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'action' => 'required|in:increase,decrease,remove'
            ]);

            $productId = $request->product_id;
            $product = Product::findOrFail($productId);
            $cart = session()->get('cart', []);

            if (!isset($cart[$productId])) {
                return redirect()->back()->with('error', 'Product not in cart');
            }

            $currentQuantity = $cart[$productId]['quantity'] ?? 1;

            switch ($request->action) {
                case 'increase':
                    $newQuantity = $currentQuantity + 1;
                    
                    if ($newQuantity > $product->stock) {
                        return redirect()->back()
                            ->with('error', 'Cannot add more than available stock. Available: ' . $product->stock);
                    }
                    
                    $cart[$productId]['quantity'] = $newQuantity;
                    break;

                case 'decrease':
                    if ($currentQuantity <= 1) {
                        unset($cart[$productId]);
                    } else {
                        $cart[$productId]['quantity'] = $currentQuantity - 1;
                    }
                    break;

                case 'remove':
                    unset($cart[$productId]);
                    break;
            }

            session()->put('cart', $cart);

            return redirect()->route('store.cart')->with('success', 'Cart updated successfully');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to proceed with checkout');
        }

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('store.cart')->with('error', 'Your cart is empty');
        }

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            $items = [];
            $errors = [];
            
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                
                if (!$product) {
                    $errors[] = "Product with ID {$productId} no longer exists";
                    continue;
                }
                
                $quantity = $item['quantity'] ?? 1;
                
                if ($product->stock < $quantity) {
                    $errors[] = "Insufficient stock for '{$product->name}'. Available: {$product->stock}, Requested: {$quantity}";
                    continue;
                }
                
                $subtotal = $product->price * $quantity;
                $totalPrice += $subtotal;
                
                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
            
            if (!empty($errors)) {
                DB::rollBack();
                return redirect()->route('store.cart')
                    ->withErrors($errors)
                    ->with('error', 'Checkout failed due to stock issues');
            }   
        
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
            ]);
                 
            foreach ($items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['product']->price,
                    'subtotal' => $item['subtotal'],
                ]);
                
                // Update product stock
                $item['product']->stock -= $item['quantity'];
                $item['product']->save();
            }
            
            DB::commit();
            
            
            session()->forget('cart');
            
            return redirect()->route('transactions.show', $transaction->id)
                ->with('success', 'Purchase completed successfully!')
                ->with('transaction_id', $transaction->id);
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'cart' => $cart
            ]);
            
            return redirect()->route('store.cart')
                ->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->route('store.cart')->with('success', 'Cart cleared successfully');
    }

    public function getCartCount()
    {
        try {
            $cart = session()->get('cart', []);
            return response()->json([
                'success' => true,
                'count' => $this->countCartItems($cart),
                'total' => $this->calculateCartTotal($cart),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'count' => 0,
                'total' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function checkStock($productId)
    {
        try {
            $product = Product::find($productId);
            
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'stock' => $product->stock,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking stock: ' . $e->getMessage()
            ], 500);
        }
    }

    private function countCartItems(array $cart): int
    {
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['quantity'] ?? 0;
        }
        return $count;
    }
    private function calculateCartTotal(array $cart): float
    {
        $total = 0;
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $total += $product->price * ($item['quantity'] ?? 0);
            }
        }
        return $total;
    }
}