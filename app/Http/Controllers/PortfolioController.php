<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    private const LOCALES = ['en', 'id'];

    public function index()
    {
        return view('home', $this->buildPortfolioViewData());
    }

    public function project(Request $request, string $index = '0')
    {
        $data = $this->buildPortfolioViewData();
        $idx = max(0, (int) $index);
        $data['activeProjectIndex'] = $idx;

        return view('home', $data);
    }

    public function lang(Request $request, string $locale)
    {
        if (in_array($locale, self::LOCALES, true)) {
            session(['locale' => $locale]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true, 'locale' => $locale]);
        }

        return redirect()->route('home');
    }

    private function buildPortfolioViewData(): array
    {
        $locale = session('locale', 'en');
        if (! in_array($locale, self::LOCALES, true)) {
            $locale = 'en';
        }
        app()->setLocale($locale);

        $data = [];
        foreach (self::LOCALES as $loc) {
            $cfg = $this->translate(config('portfolio'), $loc);

            $projects = [];
            foreach ($cfg['projects'] as $idx => $p) {
                $projects[] = ['index' => $idx] + $p;
            }

            $cards = array_map(fn ($p) => ['type' => 'project'] + $p, $projects);
            foreach ($cfg['tools'] as $i => $t) {
                $cards[] = [
                    'type' => 'tool',
                    'title' => $t['name'],
                    'sub' => $t['desc'],
                    'image' => $t['image'] ?? null,
                    'ratio' => $i % 2 ? '5/4' : '1/1',
                ];
            }

            $data[$loc] = [
                'ui' => $cfg['ui'],
                'profile' => $cfg['profile'],
                'contacts' => $cfg['contacts'],
                'brands' => $cfg['brands'],
                'projects' => $projects,
                'cards' => $cards,
                'story' => $cfg['story'],
                'sections' => $cfg['sections'],
            ];
        }

        return [
            'locale' => $locale,
            'i18n' => $data,
            'ui' => $data[$locale]['ui'],
            'profile' => $data[$locale]['profile'],
            'contacts' => $data[$locale]['contacts'],
            'brands' => $data[$locale]['brands'],
            'gradients' => config('portfolio.gradients'),
            'projects' => $data[$locale]['projects'],
            'cards' => $data[$locale]['cards'],
            'story' => $data[$locale]['story'],
            'sections' => $data[$locale]['sections'],
        ];
    }

    private function translate($value, string $locale)
    {
        if (! is_array($value)) {
            return $value;
        }

        if (count($value) === 2 && array_key_exists('en', $value) && array_key_exists('id', $value)) {
            return $value[$locale];
        }

        return array_map(fn ($v) => $this->translate($v, $locale), $value);
    }
}
