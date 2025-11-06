<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\CartItem;
use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $quantity = 1;

    public function mount($slug)
    {
        $this->product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function increment()
    {
        if ($this->quantity < $this->product->stock) {
            $this->quantity++;
        }
    }

    public function decrement()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        if (!auth()->check()) {
            session()->flash('error', 'Silakan login terlebih dahulu!');
            return redirect()->route('login');
        }

        if ($this->product->stock < $this->quantity) {
            session()->flash('error', 'Stok tidak mencukupi!');
            return;
        }

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $this->product->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $this->quantity;
            
            if ($newQuantity > $this->product->stock) {
                session()->flash('error', 'Jumlah melebihi stok yang tersedia!');
                return;
            }
            
            $cartItem->update(['quantity' => $newQuantity]);
            session()->flash('success', 'Jumlah produk di keranjang diperbarui!');
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $this->product->id,
                'quantity' => $this->quantity,
            ]);
            session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        }

        $this->dispatch('cartUpdated');
        $this->quantity = 1;
    }

    public function render()
    {
        return view('livewire.product-detail');
    }
}