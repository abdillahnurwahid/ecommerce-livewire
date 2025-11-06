<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\CartItem;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    public $selectedCategory = null;
    public $search = '';

    protected $queryString = ['selectedCategory', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    public function addToCart($productId)
    {
        if (!auth()->check()) {
            session()->flash('error', 'Silakan login terlebih dahulu!');
            return redirect()->route('login');
        }

        $product = Product::findOrFail($productId);

        if ($product->stock < 1) {
            session()->flash('error', 'Produk tidak tersedia!');
            return;
        }

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            if ($cartItem->quantity < $product->stock) {
                $cartItem->increment('quantity');
                session()->flash('success', 'Jumlah produk di keranjang ditambahkan!');
            } else {
                session()->flash('error', 'Stok tidak mencukupi!');
                return;
            }
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
                'quantity' => 1,
            ]);
            session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        }

        $this->dispatch('cartUpdated');
    }

    public function render()
    {
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->get();
        
        $products = Product::with('category')
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->selectedCategory, function ($query) {
                $query->where('category_id', $this->selectedCategory);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.product-list', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}