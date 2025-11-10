<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    private function calculateCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $price = isset($item['price']) ? floatval(str_replace(["$", ","], '', $item['price'])) : 0.0;
            $quantity = isset($item['quantity']) ? intval($item['quantity']) : 0;
            $total += $price * $quantity;
        }
        return $total;
    }

    public function addToCart(Request $request)
    {
        try {
            // store a clean numeric price (float) in the session to avoid formatting issues
            $cleanPrice = floatval(str_replace(['$', ','], '', $request->price));
            $product = [
                'id' => $request->id,
                'title' => $request->title,
                'price' => $cleanPrice,
                'image' => $request->image,
                'quantity' => 1
            ];

            $cart = Session::get('cart', []);

            if(isset($cart[$request->id])) {
                $cart[$request->id]['quantity']++;
            } else {
                $cart[$request->id] = $product;
            }

            Session::put('cart', $cart);

            $cartCount = count($cart);
            $cartTotal = $this->calculateCartTotal($cart);

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cartCount' => $cartCount,
                'cartTotal' => $cartTotal
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding product to cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getCartCount()
    {
        try {
            $cart = Session::get('cart', []);
            $total = $this->calculateCartTotal($cart);
            return response()->json([
                'success' => true,
                'count' => count($cart),
                'total' => $total,
                'subtotal' => $total,
                'tax' => $total * 0.1
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error getting cart count',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function viewCart()
    {
        try {
            $cart = Session::get('cart', []);
            return view('cart', compact('cart'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error viewing cart');
        }
    }
    

    public function updateCart(Request $request)
    {
        try {
            if($request->id && $request->quantity) {
                $cart = Session::get('cart', []);
                if(isset($cart[$request->id])) {
                    $cart[$request->id]['quantity'] = max(1, intval($request->quantity));
                    Session::put('cart', $cart);
                    
                    $total = $this->calculateCartTotal($cart);
                    return response()->json([
                        'success' => true,
                        'message' => 'Cart updated successfully',
                        'total' => $total,
                        'subtotal' => $total,
                        'tax' => $total * 0.1
                    ]);
                }
            }
            return response()->json([
                'success' => false,
                'message' => 'Invalid request'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function removeFromCart(Request $request)
    {
        try {
            if($request->id) {
                $cart = Session::get('cart', []);
                if(isset($cart[$request->id])) {
                    unset($cart[$request->id]);
                    Session::put('cart', $cart);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Product removed from cart',
                        'cartCount' => count($cart)
                    ]);
                }
            }
            return response()->json([
                'success' => false,
                'message' => 'Invalid request'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing item from cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}