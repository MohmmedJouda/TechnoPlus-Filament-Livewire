<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Category;
use Livewire\Attributes\Url;
use Livewire\Component;

class ShowBlog extends Component
{
    #[Url]
    public $categorySlug = null;

    public function render()
    {
        $paginate = 10;
        $categories = Category::all();
        if (!empty($this->categorySlug)) {
            $category = Category::where('slug', $this->categorySlug)->first();
            if (empty($category)) {
                abort(404);
            }
            $articales = Article::orderBy("created_at", "DESC")
                ->where('category_id', $category->id)
                ->where('status', 1)
                ->paginate($paginate);
        } else {
            $articales = Article::orderBy("created_at", "DESC")
                ->where('status', 1)
                ->paginate($paginate);
        }
        $latesArticales =  Article::orderBy("created_at", "DESC")
            ->where('status', 1)
            ->get()
            ->take(3);

        return view('livewire.show-blog', [
            'articales' => $articales,
            'categories' => $categories,
            'latesArticales' => $latesArticales,
        ]);
    }
}
