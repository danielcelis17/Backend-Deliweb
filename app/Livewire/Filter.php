<?php

namespace App\Livewire;

use Livewire\Component;

class Filter extends Component
{
    public $family_id;

    public function render()
    {
        $options = Option::whereHas('products.subcategory.category', function($query) use ($family){
            $query->where('family_id', family->id);
        })->with([
            'features' => function($query) use ($family){
                $query->whereHas('variants.product.subcategory.category', function($query))
                    $query->where('family_id', $family->id);
                ]);
            }
        ])
        ->get();

        return $options;

        return view('families.show', compact('family'));
    }
}