<?php

namespace App\Livewire;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Checkout extends Component
{
    public $cartItems = [];
    public $customer_name;
    public $customer_email;
    public $customer_phone;
    public $shipping_address;
    public $notes;

    protected $rules = [
        'customer_name' => 'required|string|max:255',
        'customer_email' => 'required|email|max:255',
        'customer_phone' => 'required|string|max:20',
        'shipping_address' => 'required|string|max:500',
        'notes' => 'nullable|string|max:500',
    ];

    protected $messages = [
        'customer_name.required' => 'Nama harus diisi',
        'customer_email.required' => 'Email harus diisi',
        'customer_email.email' => 'Format email tidak valid',
        'customer_phone.required' => 'Nomor telepon harus diisi',
        'shipping_address.required' => 'Alamat pengiriman harus diisi',
    ];

    public function mount()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($this->cartItems->isEmpty()) {
            session()->flash('error', 'Keranjang Anda kosong!');
            return redirect()->route('cart');
        }

        $this->customer_name = auth()->user()->name;
        $this->customer_email = auth()->user()->email;
    }

    public function placeOrder()
    {
        $this->validate();

        foreach ($this->cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                session()->flash('error', "Stok {$item->product->name} tidak mencukupi!");
                return;
            }
        }

        DB::beginTransaction();
        try {
            $totalAmount = $this->cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'customer_name' => $this->customer_name,
                'customer_email' => $this->customer_email,
                'customer_phone' => $this->customer_phone,
                'shipping_address' => $this->shipping_address,
                'notes' => $this->notes,
            ]);

            foreach ($this->cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::where('user_id', auth()->id())->delete();

            DB::commit();

            session()->flash('success', 'Pesanan berhasil dibuat! Nomor pesanan: ' . $order->order_number);
            $this->dispatch('cartUpdated');
            
            return redirect()->route('order.success', ['orderNumber' => $order->order_number]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getSubtotalProperty()
    {
        return $this->cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
    }

    public function render()
    {
        return view('livewire.checkout', [
            'subtotal' => $this->subtotal,
        ]);
    }
}