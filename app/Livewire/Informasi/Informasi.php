<?php

namespace App\Livewire\Informasi;

use App\Services\MarkdownService;
use Livewire\Component;

class Informasi extends Component
{
    public $articles = [];
    public $selectedArticle = null;
    public $searchQuery = '';
    public $selectedCategory = '';

    protected $markdownService;

    public function boot(MarkdownService $markdownService)
    {
        $this->markdownService = $markdownService;
    }

    public function mount()
    {
        $this->loadArticles();
    }

    public function loadArticles()
    {
        $this->articles = $this->markdownService->getAllArticles();
    }

    public function viewArticle($slug)
    {
        $this->selectedArticle = $this->markdownService->getArticle($slug);
    }

    public function backToList()
    {
        $this->selectedArticle = null;
    }

    public function updatedSearchQuery()
    {
        if (empty($this->searchQuery)) {
            $this->loadArticles();
        } else {
            $this->articles = $this->markdownService->searchArticles($this->searchQuery);
        }
    }

    public function filterByCategory($category)
    {
        $this->selectedCategory = $category;

        if (empty($category)) {
            $this->loadArticles();
        } else {
            $this->articles = $this->markdownService->getArticlesByCategory($category);
        }
    }

    public function render()
    {
        return view('livewire.informasi.informasi');
    }
}
