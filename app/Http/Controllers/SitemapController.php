<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $routes = [
            'home' => ['priority' => '1.0', 'changefreq' => 'weekly'],
            'products' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'warranty' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            'profile' => ['priority' => '0.7', 'changefreq' => 'monthly'],
            'reviews' => ['priority' => '0.6', 'changefreq' => 'weekly'],
        ];

        $lastmod = now()->toAtomString();
        $urls = '';
        foreach ($routes as $route => $meta) {
            $urls .= '<url>'
                .'<loc>'.e(route($route)).'</loc>'
                .'<lastmod>'.$lastmod.'</lastmod>'
                .'<changefreq>'.$meta['changefreq'].'</changefreq>'
                .'<priority>'.$meta['priority'].'</priority>'
                .'</url>';
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            .$urls
            .'</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
