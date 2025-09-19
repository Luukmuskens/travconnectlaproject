<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ShowcaseController extends Controller
{
    private string $dataPath = 'showcase/data.json';

    private function readData(): array
    {
        if (Storage::exists($this->dataPath)) {
            $contents = Storage::get($this->dataPath);
            $decoded = json_decode($contents, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
    }

    private function writeData(array $data): void
    {
        Storage::put($this->dataPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public function edit()
    {
        $data = $this->readData();
        return view('showcase', ['data' => $data]);
    }

    public function view()
    {
        $data = $this->readData();
        return view('showcase_view', ['data' => $data]);
    }

    public function store(Request $request)
    {
        $step = $request->input('step');
        $data = $this->readData();

        switch ($step) {
            case '1':
                $validated = $request->validate([
                    'contact_name' => ['nullable', 'string', 'max:255'],
                    'company' => ['nullable', 'string', 'max:255'],
                    'phone' => ['nullable', 'string', 'max:100'],
                    'email' => ['nullable', 'email', 'max:255'],
                    'address1' => ['nullable', 'string', 'max:255'],
                    'address2' => ['nullable', 'string', 'max:255'],
                    'zip' => ['nullable', 'string', 'max:50'],
                    'city' => ['nullable', 'string', 'max:100'],
                    'state' => ['nullable', 'string', 'max:100'],
                    'country' => ['nullable', 'string', 'max:100'],
                    'main_category' => ['nullable', 'string', 'max:100'],
                    'sub_category' => ['nullable', 'string', 'max:100'],
                    'description' => ['nullable', 'string'],
                    'overview' => ['nullable', 'string'],
                    'hide_city_state' => ['nullable', 'boolean'],
                    'hide_logo' => ['nullable', 'boolean'],
                    'hide_map' => ['nullable', 'boolean'],
                ]);
                $data['step1'] = $validated;
                $this->writeData($data);
                return back()->with('status', 'Step 1 opgeslagen.');

            case '2':
                $validated = $request->validate([
                    'homepage' => ['nullable', 'url'],
                    'reservation' => ['nullable', 'url'],
                    'video' => ['nullable', 'url'],
                    // Socials optional; just accept strings/urls
                ]);
                $data['step2'] = $validated;
                $this->writeData($data);
                return back()->with('status', 'Step 2 opgeslagen.');

            case '3':
                $validated = $request->validate([
                    'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,svg', 'max:5120'],
                    'gallery.*' => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:8192'],
                    'brochure' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
                ]);

                $uploads = $data['step3'] ?? [];
                if ($request->hasFile('logo')) {
                    $path = $request->file('logo')->store('public/showcase');
                    $uploads['logo'] = Storage::url($path);
                }
                if ($request->hasFile('gallery')) {
                    $uploads['gallery'] = $uploads['gallery'] ?? [];
                    foreach ($request->file('gallery') as $img) {
                        $path = $img->store('public/showcase');
                        $uploads['gallery'][] = Storage::url($path);
                    }
                }
                if ($request->hasFile('brochure')) {
                    $path = $request->file('brochure')->store('public/showcase');
                    $uploads['brochure'] = Storage::url($path);
                }
                $data['step3'] = $uploads;
                $this->writeData($data);
                return back()->with('status', 'Bestanden geüpload.');

            case '4':
                $validated = $request->validate([
                    'faq' => ['nullable', 'array'],
                    'faq.*.q' => ['nullable', 'string', 'max:255'],
                    'faq.*.a' => ['nullable', 'string'],
                ]);
                $data['step4'] = $validated['faq'] ?? [];
                $this->writeData($data);
                return back()->with('status', 'FAQ opgeslagen.');

            default:
                return back()->with('status', 'Onbekende stap.');
        }
    }
}


