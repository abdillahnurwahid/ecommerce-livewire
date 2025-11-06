<?php

namespace App\Livewire;

use App\Models\CartItem;
use Livewire\Component;

class ShoppingCart extends Component
{
    public $cartItems = [];
    
    protected $listeners = ['cartUpdated' => 'loadCart'];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        if (auth()->check()) {
            $this->cartItems = CartItem::with('product')
                ->where('user_id', auth()->id())
                ->get();
        }
    }

    public function updateQuantity($cartItemId, $action)
    {
        $cartItem = CartItem::where('id', $cartItemId)
            ->where('user_id', auth()->id())
            ->first();

        if (!$cartItem) {
            session()->flash('error', 'Item tidak ditemukan!');
            return;
        }

        if ($action === 'increment') {
            if ($cartItem->quantity < $cartItem->product->stock) {
                $cartItem->increment('quantity');
                session()->flash('success', 'Jumlah diperbarui!');
            } else {
                session()->flash('error', 'Stok tidak mencukupi!');
            }
        } elseif ($action === 'decrement') {
            if ($cartItem->quantity > 1) {
                $cartItem->decrement('quantity');
                session()->flash('success', 'Jumlah diperbarui!');
            } else {
                session()->flash('error', 'Jumlah minimal adalah 1!');
            }
        }

        $this->loadCart();
        $this->dispatch('cartUpdated');
    }

    public function removeItem($cartItemId)
    {
        CartItem::where('id', $cartItemId)
            ->where('user_id', auth()->id())
            ->delete();

        session()->flash('success', 'Produk berhasil dihapus dari keranjang!');
        $this->loadCart();
        $this->dispatch('cartUpdated');
    }

    public function clearCart()
    {
        CartItem::where('user_id', auth()->id())->delete();
        
        session()->flash('success', 'Keranjang berhasil dikosongkan!');
        $this->loadCart();
        $this->dispatch('cartUpdated');
    }

    public function getSubtotalProperty()
    {
        return $this->cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
    }

    public function render()
    {
        return view('livewire.shopping-cart', [
            'subtotal' => $this->subtotal,
        ]);
    }
}