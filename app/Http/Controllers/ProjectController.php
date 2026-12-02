<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use App\Models\Technology;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $portos = Portofolio::query()
            ->select('id', 'name', 'image', 'slug', 'tumbnail', 'create_date', 'description', 'technologies')
            ->orderByRaw('COALESCE(create_date, created_at, id) DESC')
            ->paginate(9)
            ->through(function (Portofolio $p): Portofolio {
                if (is_string($p->technologies)) {
                    $p->technologies = array_values(array_filter(array_map('trim', explode(',', $p->technologies))));
                } elseif (! is_array($p->technologies)) {
                    $p->technologies = [];
                }

                return $p;
            });

        $techMap = Technology::resolvedMap();

        return view('portofolio', compact('portos', 'techMap'));
    }

    public function show(string $id): View
    {
        $portofolio = Portofolio::where('slug', $id)
            ->when(is_numeric($id), fn ($q) => $q->orWhere('id', $id))
            ->firstOrFail();

        $thumb = $portofolio->tumbnail
            ?? $portofolio->thumbnail
            ?? null;

        $coverUrl = $thumb ? Storage::url($thumb) : asset('default/Baner.png');

        $gallery = [];
        if ($portofolio->image) {
            $raw = is_array($portofolio->image) ? $portofolio->image : json_decode($portofolio->image, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($raw)) {
                $gallery = collect($raw)->filter()->map(fn ($p) => Storage::url($p))->values()->all();
            }
        }

        $dateText = null;
        if (! empty($portofolio->create_date)) {
            try {
                $dateText = Carbon::parse($portofolio->create_date)->translatedFormat('d M Y');
            } catch (\Throwable) {
                $dateText = null;
            }
        }

        $others = Portofolio::where('id', '!=', $portofolio->id)
            ->orderByDesc('create_date')
            ->take(6)
            ->get();

        $technologies = collect(
            is_array($portofolio->technologies)
                ? $portofolio->technologies
                : (json_decode($portofolio->technologies ?? '[]', true)
                    ?: (is_string($portofolio->technologies ?? null)
                        ? explode(',', $portofolio->technologies) : []))
        )
            ->map(fn ($t) => strtolower(trim((string) $t)))
            ->filter()
            ->values()
            ->all();

        $techMap = Technology::resolvedMap();

        return view('show', compact('portofolio', 'coverUrl', 'gallery', 'dateText', 'others', 'technologies', 'techMap'));
    }
}
