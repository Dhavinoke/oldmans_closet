<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the cart.
     */
    public function index()
    {
        $cartItems = CartItem::with(['product.images', 'product.category'])
            ->where('user_id', Auth::id())
            ->get();
        
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Check stock
        if ($product->stock < $validated['quantity']) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $validated['quantity'];
            
            if ($product->stock < $newQuantity) {
                return back()->with('error', 'Not enough stock available.');
            }
            
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        // Ensure user owns this cart item
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Check stock
        if ($cartItem->product->stock < $validated['quantity']) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cartItem->update($validated);

        return back()->with('success', 'Cart updated!');
    }

    /**
     * Remove item from cart.
     */
    public function remove(CartItem $cartItem)
    {
        // Ensure user owns this cart item
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart!');
    }

    /**
     * Generate WhatsApp checkout link.
     */
    public function checkout()
    {
        $cartItems = CartItem::with(['product.images'])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty!');
        }

        $user = Auth::user();
        $message = "Hello! I'd like to order:\n\n";
        
        $total = 0;
        foreach ($cartItems as $item) {
            $subtotal = $item->product->price * $item->quantity;
            $total += $subtotal;
            $message .= "• {$item->product->name}\n";
            $message .= "  Quantity: {$item->quantity}\n";
            $message .= "  Price: Rp " . number_format($item->product->price, 0, ',', '.') . "\n";
            $message .= "  Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n\n";
        }
        
        $message .= "Total: Rp " . number_format($total, 0, ',', '.') . "\n\n";
        $message .= "Name: {$user->name}\n";
        $message .= "Email: {$user->email}\n";
        
        if ($user->phone_number) {
            $message .= "Phone: {$user->phone_number}\n";
        }

        // Replace with your WhatsApp business number
        $whatsappNumber = '6281234567890'; // Change this to your number
        $encodedMessage = urlencode($message);
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";

        return redirect()->away($whatsappUrl);
    }

    /**
     * Clear cart after successful order.
     */
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();
        
        return redirect()->route('dashboard')->with('success', 'Thank you for your order!');
    }
}