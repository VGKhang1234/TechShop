<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Allow: /css/',
            'Allow: /js/',
            'Allow: /img/',
            'Allow: /build/',
            'Allow: /storage/',
            'Disallow: /admin/',
            'Disallow: /dang-nhap',
            'Disallow: /dang-ky',
            'Disallow: /gio-hang',
            'Disallow: /thanh-toan',
            'Sitemap: '.route('sitemap'),
            '',
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $urls = collect([
            route('home'),
            route('about'),
            route('news.index'),
            route('contact.create'),
        ])
            ->merge(Category::query()->orderBy('slug')->pluck('slug')->map(
                fn (string $slug): string => route('categories.show', ['category' => $slug]),
            ))
            ->merge(Product::active()->orderBy('slug')->pluck('slug')->map(
                fn (string $slug): string => route('products.show', ['product' => $slug]),
            ))
            ->merge(BlogPost::published()->orderBy('slug')->pluck('slug')->map(
                fn (string $slug): string => route('news.show', ['post' => $slug]),
            ))
            ->unique()
            ->values();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $xml .= '<url><loc>'.htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc></url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
