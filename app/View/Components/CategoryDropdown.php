<?php

namespace App\View\Components;

use App\Categories;
use Illuminate\View\Component;

class CategoryDropdown extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.category-dropdown',[
        'categories'=>Categories::all(),
        'currentCategories'=>Categories::firstWhere('slug',request('category')),
        ]
    );
    }
}
