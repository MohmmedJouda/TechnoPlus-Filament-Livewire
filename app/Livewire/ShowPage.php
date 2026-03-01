<?php

namespace App\Livewire;

use App\Models\Page;
use Livewire\Component;

class ShowPage extends Component
{
    public $PageId = null;
    public function mount($id)
    {
        $this->PageId = $id;
    }
    public function render()
    {
        
        $page = Page::findOrFail($this->PageId);
        return view(
            'livewire.show-page',
            [
                'page' => $page
            ]
        );
    }
}
