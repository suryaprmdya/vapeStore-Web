<?php

namespace App\Livewire\Pages\Products;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ProductsIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $category = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->category, function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', $this->category);
                });
            })
            ->latest()
            ->paginate(12);

        return view('livewire.pages.products.products-index', [
            'products' => $products,
            // 'categories' => Category::withCount('products')->orderBy('name')->get(),
            'categories' => Category::query()->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])->orderBy('name')->get(),
            'totalProducts' => Product::query()->where('is_active', true)->count(),
        ]);
    }
}
