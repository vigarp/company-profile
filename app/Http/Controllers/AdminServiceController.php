<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminServiceController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $services = Service::latest()->get();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $categories = $this->availableCategories();
        $statuses = Service::STATUSES;

        return view('admin.services.create', compact('categories', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100', Rule::in($this->availableCategories())],
            'description' => ['required', 'string'],
            'technologies' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(Service::STATUSES)],
            'features_text' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['image'] = $this->storeImage($request->file('image'));
        $data['features'] = $this->parseFeatures($data['features_text'] ?? null);
        $data['is_active'] = $request->boolean('is_active', true);
        unset($data['features_text']);

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(string|int $id): View
    {
        $service = Service::findOrFail($id);
        $categories = $this->availableCategories();
        $statuses = Service::STATUSES;

        return view('admin.services.edit', compact('service', 'categories', 'statuses'));
    }

    public function update(Request $request, string|int $id): RedirectResponse
    {
        $service = Service::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100', Rule::in($this->availableCategories())],
            'description' => ['required', 'string'],
            'technologies' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(Service::STATUSES)],
            'features_text' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($service->image);
            $data['image'] = $this->storeImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $data['features'] = $this->parseFeatures($data['features_text'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['features_text']);

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(string|int $id): RedirectResponse
    {
        $service = Service::findOrFail($id);
        $this->deleteImage($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    public function cetakPdf(): Response
    {
        $services = Service::orderBy('category')->orderBy('title')->get();
        $pdf = Pdf::loadView('admin.services.pdf', compact('services'))->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-layanan.pdf');
    }

    /**
     * @return list<string>
     */
    private function availableCategories(): array
    {
        return array_values(array_unique(array_merge(
            Service::CATEGORIES,
            Service::distinct()->pluck('category')->filter()->all(),
        )));
    }

    /**
     * @return list<string>
     */
    private function parseFeatures(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []),
            fn (string $line): bool => $line !== '',
        ));
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (Service::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
