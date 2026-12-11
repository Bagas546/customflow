<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Tampilkan isi keranjang belanja customer yang sedang login.
     */
    public function index(Request $request): View
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with(['variant.product.images', 'variant.product.category'])
            ->latest()
            ->get();

        $subtotal = 0;
        $totalQty = 0;
        $hasIssue = false;

        foreach ($cartItems as $item) {
            $variant = $item->variant;
            $product = $variant?->product;
            $isAvailable = $variant !== null
                && $product !== null
                && $product->is_active
                && ! $product->trashed()
                && $variant->stock >= $item->qty;

            $item->is_available = $isAvailable;

            if ($variant && $product && $product->is_active && ! $product->trashed()) {
                $subtotal += $variant->price * $item->qty;
                $totalQty += $item->qty;
            }

            if (! $isAvailable) {
                $hasIssue = true;
            }
        }

        return view('customer.cart.index', compact('cartItems', 'subtotal', 'totalQty', 'hasIssue'));
    }

    /**
     * Tambahkan varian produk ke keranjang customer.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($data['product_variant_id']);

        if (! $variant->product || ! $variant->product->is_active || $variant->product->trashed()) {
            return back()
                ->withErrors(['product_variant_id' => 'Produk atau varian tidak tersedia.'])
                ->withInput();
        }

        if ($variant->stock < 1) {
            return back()
                ->withErrors(['qty' => 'Stok varian ini sedang habis.'])
                ->withInput();
        }

        $cartItem = CartItem::where('user_id', $request->user()->id)
            ->where('product_variant_id', $variant->id)
            ->first();

        $requestedQty = (int) $data['qty'];
        $newQty = ($cartItem ? $cartItem->qty : 0) + $requestedQty;

        if ($newQty > $variant->stock) {
            return back()
                ->withErrors(['qty' => "Jumlah melebihi stok tersedia ({$variant->stock})."])
                ->withInput();
        }

        if ($cartItem) {
            $cartItem->update(['qty' => $newQty]);
        } else {
            CartItem::create([
                'user_id' => $request->user()->id,
                'product_variant_id' => $variant->id,
                'qty' => $requestedQty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Perbarui jumlah item di keranjang.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $variant = $cartItem->variant()->with('product')->first();

        if (! $variant || ! $variant->product || ! $variant->product->is_active || $variant->product->trashed()) {
            return back()->withErrors(['qty' => 'Varian ini sudah tidak tersedia. Silakan hapus dari keranjang.']);
        }

        $qty = (int) $data['qty'];

        if ($qty > $variant->stock) {
            return back()->withErrors(['qty' => "Jumlah melebihi stok tersedia ({$variant->stock})."]);
        }

        $cartItem->update(['qty' => $qty]);

        return redirect()->route('cart.index')->with('success', 'Jumlah keranjang diperbarui.');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
