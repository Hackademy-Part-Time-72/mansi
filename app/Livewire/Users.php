<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class Users extends Component
{
    public $search = '';
    public function render()

    {
        if ($this->search) {
            $products =  Product::where('name', 'LIKE', '%' . $this->search . '%')->get();
        } else {
            $products = Product::all();
        }

        return view('livewire.users', ['products' => $products]);
    }
}
