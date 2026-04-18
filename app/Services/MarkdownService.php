<?php

namespace App\Services;

use League\CommonMark\CommonMarkConverter;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;
use Illuminate\Support\Facades\File;
use Symfony\Component\Yaml\Yaml;

class MarkdownService
{
    protected $converter;
    protected $basePath;

    public function __construct()
    {
        // Setup CommonMark with GitHub Flavored Markdown
        $environment = new Environment([
            'html_input' => 'allow',
            'allow_unsafe_links' => false,
        ]);

        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new GithubFlavoredMarkdownExtension());

        $this->converter = new MarkdownConverter($environment);
        $this->basePath = resource_path('markdown/informasi');
    }

    /**
     * Get all markdown articles
     */
    public function getAllArticles()
    {
        $articles = [];
        $files = File::glob($this->basePath . '/*.md');

        foreach ($files as $file) {
            $article = $this->parseMarkdownFile($file);
            if ($article) {
                $articles[] = $article;
            }
        }

        // Sort by date descending
        usort($articles, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return $articles;
    }

    /**
     * Get single article by slug
     */
    public function getArticle($slug)
    {
        $filePath = $this->basePath . '/' . $slug . '.md';

        if (!File::exists($filePath)) {
            return null;
        }

        return $this->parseMarkdownFile($filePath);
    }

    /**
     * Parse markdown file with frontmatter
     */
    protected function parseMarkdownFile($filePath)
    {
        $content = File::get($filePath);

        // Extract frontmatter and content
        $parts = $this->extractFrontmatter($content);

        if (!$parts) {
            return null;
        }

        $frontmatter = $parts['frontmatter'];
        $markdown = $parts['content'];

        // Convert markdown to HTML
        $html = $this->converter->convert($markdown)->getContent();

        // Get slug from filename
        $slug = basename($filePath, '.md');

        return [
            'slug' => $slug,
            'title' => $frontmatter['title'] ?? 'Untitled',
            'author' => $frontmatter['author'] ?? 'Unknown',
            'date' => $frontmatter['date'] ?? now()->format('Y-m-d'),
            'category' => $frontmatter['category'] ?? 'Uncategorized',
            'image' => $frontmatter['image'] ?? '/images/default.jpg',
            'excerpt' => $frontmatter['excerpt'] ?? '',
            'content' => $html,
        ];
    }

    /**
     * Extract YAML frontmatter from markdown
     */
    protected function extractFrontmatter($content)
    {
        // Check if content starts with ---
        if (!preg_match('/^---\s*\n(.*?)\n---\s*\n(.*)$/s', $content, $matches)) {
            return null;
        }

        try {
            $frontmatter = Yaml::parse($matches[1]);
            $content = $matches[2];

            return [
                'frontmatter' => $frontmatter,
                'content' => $content,
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Search articles by query
     */
    public function searchArticles($query)
    {
        $articles = $this->getAllArticles();

        return array_filter($articles, function ($article) use ($query) {
            $searchIn = strtolower($article['title'] . ' ' . $article['excerpt'] . ' ' . $article['category']);
            return str_contains($searchIn, strtolower($query));
        });
    }

    /**
     * Get articles by category
     */
    public function getArticlesByCategory($category)
    {
        $articles = $this->getAllArticles();

        return array_filter($articles, function ($article) use ($category) {
            return strtolower($article['category']) === strtolower($category);
        });
    }
}
