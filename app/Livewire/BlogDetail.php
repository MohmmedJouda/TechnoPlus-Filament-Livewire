<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;

class BlogDetail extends Component
{
    public $blogID;

    public function mount($id)
    {
        $this->blogID = $id;
    }
    public function render()
    {
        $articale = Article::findOrFail($this->blogID);
        return view('livewire.blog-detail', [
            'articale' => $articale,
        ]);
    }
}
