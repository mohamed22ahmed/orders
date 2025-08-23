<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.product');
        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'cart_id' => $item->cart_id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
                'product' => new ProductResource($item->product),
            ];
        });

        $subtotal = $cart->items->sum(function ($item) {
            return $item->subtotal;
        });

        return response()->json([
            'subtotal' => $subtotal,
            'cart' => $cart,
            'items' => $items,
            'total' => $cart->total,
            'items_count' => $cart->items_count
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Out of stock'
            ], 400);
        }

        $cart = $this->getOrCreateCart();
        $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($product->stock < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Out of stock'
                ], 400);
            }
            $cartItem->update(['quantity' => $newQuantity]);
            $product->decrement('stock', $request->quantity);
        } else {
            $cart->items()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);
            $product->decrement('stock', $request->quantity);
        }

        $cart->load('items.product');
        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'cart_id' => $item->cart_id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
                'product' => new ProductResource($item->product),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully',
            'cart' => $cart,
            'items' => $items,
            'items_count' => $cart->items_count
        ]);
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::with('product')->findOrFail($itemId);
        $cart = $this->getOrCreateCart();

        if ($cartItem->cart_id !== $cart->id) {
            return response()->json([
                'success' => false,
                'message' => 'Not authorized'
            ], 403);
        }

        $product = $cartItem->product;
        $oldQuantity = $cartItem->quantity;
        $newQuantity = $request->quantity;
        $quantityDiff = $newQuantity - $oldQuantity;

        if ($quantityDiff > 0 && $product->stock < $quantityDiff) {
            return response()->json([
                'success' => false,
                'message' => 'Out of stock'
            ], 400);
        }

        $cartItem->update([
            'quantity' => $newQuantity,
            'price' => $product->price
        ]);

        if ($quantityDiff > 0) {
            $product->decrement('stock', $quantityDiff);
        } elseif ($quantityDiff < 0) {
            $product->increment('stock', abs($quantityDiff));
        }

        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'cart_id' => $item->cart_id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
                'product' => new ProductResource($item->product),
            ];
        });

        $subtotal = $cart->items->sum(function ($item) {
            return $item->subtotal;
        });

        return response()->json([
            'success' => true,
            'message' => 'Quantity updated successfully',
            'cart' => $cart,
            'items' => $items,
            'total' => $cart->total,
            'subtotal' => $subtotal,
            'items_count' => $cart->items_count
        ]);
    }

    public function remove($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        $cart = $this->getOrCreateCart();

        if ($cartItem->cart_id !== $cart->id) {
            return response()->json([
                'success' => false,
                'message' => 'Not authorized'
            ], 403);
        }

        $product = Product::find($cartItem->product_id);
        if ($product) {
            $product->increment('stock', $cartItem->quantity);
        }

        $cartItem->delete();

        $cart->load('items.product');
        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'cart_id' => $item->cart_id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
                'product' => new ProductResource($item->product),
            ];
        });

        $subtotal = $cart->items->sum(function ($item) {
            return $item->subtotal;
        });

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart successfully',
            'cart' => $cart,
            'items' => $items,
            'total' => $cart->total,
            'subtotal' => $subtotal,
            'items_count' => $cart->items_count
        ]);
    }

    public function clear()
    {
        $cart = $this->getOrCreateCart();
        foreach ($cart->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->increment('stock', $item->quantity);
            }
        }
        $cart->items()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully',
            'cart' => $cart,
            'items_count' => 0
        ]);
    }

    private function getOrCreateCart()
    {
        $sessionId = Session::getId();
        $userId = Auth::user()?->id;

        $cart = Cart::where(function($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->first();

        if (!$cart) {
            $cart = Cart::create([
                'user_id' => $userId,
                'session_id' => $sessionId
            ]);
        }

        return $cart;
    }
}
