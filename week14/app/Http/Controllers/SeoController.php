<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * GET /sitemap.xml — daftar URL penting yang ingin diinformasikan ke search engine.
     */
    public function sitemap(): Response
    {
        $urls = [[
            'loc'     => route('programs.index'),
            'lastmod' => Program::query()->max('updated_at'),
        ]];

        foreach (Program::query()->orderBy('id')->get(['slug', 'updated_at']) as $program) {
            $urls[] = [
                'loc'     => route('programs.show', $program),
                'lastmod' => $program->updated_at,
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n    <loc>" . e($url['loc']) . "</loc>\n";
            if ($url['lastmod']) {
                $xml .= '    <lastmod>' . \Illuminate\Support\Carbon::parse($url['lastmod'])->toAtomString() . "</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * GET /robots.txt — instruksi crawling (BUKAN mekanisme keamanan).
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /api/',
            'Disallow: /program/tambah',
            'Disallow: /program/*/ubah',
            '',
            'Sitemap: ' . route('seo.sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
