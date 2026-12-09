<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Chamber;
use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::published()->ordered()->get();

        return view('site.services.index', [
            'services' => $services,
            'symptoms' => $this->symptomIndex($services),
            'chambers' => Chamber::published()->ordered()->get(),
        ]);
    }

    /**
     * The symptom index: each symptom in config('site.symptom_index') with the published
     * services it links to, in the configured order; symptoms left with none are dropped.
     *
     * @param  Collection<int, Service>  $services
     * @return Collection<int, array{key: string, services: Collection<int, Service>}>
     */
    private function symptomIndex(Collection $services): Collection
    {
        $bySlug = $services->keyBy('slug');

        return collect(config('site.symptom_index', []))
            ->map(fn (array $slugs, string $key): array => [
                'key' => $key,
                'services' => collect($slugs)->map(fn (string $slug) => $bySlug->get($slug))->filter()->values(),
            ])
            ->filter(fn (array $symptom): bool => $symptom['services']->isNotEmpty())
            ->values();
    }

    public function show(string $slug): View
    {
        $service = Service::published()->where('slug', $slug)->firstOrFail();

        return view('site.services.show', [
            'service' => $service,
            'others' => Service::published()->ordered()->whereKeyNot($service->getKey())->get(),
        ]);
    }
}
