<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser as PdfParser;

class ProjectController extends Controller
{
    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'business_name' => 'required|string|max:120',
            'city'          => 'required|string|max:120',
            'links'         => 'nullable|string',
            'notes'         => 'nullable|string',
            'pdfs.*'        => 'nullable|file|mimes:pdf|max:10240',
            'photos.*'      => 'nullable|image|max:5120',
        ]);

        $project = Project::create([
            'slug'          => Str::slug($data['business_name']) . '-' . Str::lower(Str::random(5)),
            'business_name' => $data['business_name'],
            'city'          => $data['city'],
            'status'        => 'needs_review',
        ]);

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('business_photos', 'public');
                $photoPaths[] = '/storage/' . $path;
            }
        }
        $project->update(['photos' => $photoPaths]);

        if ($request->hasFile('pdfs')) {
            $parser = new PdfParser();
            foreach ($request->file('pdfs') as $pdfFile) {
                try {
                    $text = Str::limit($parser->parseFile($pdfFile->getPathname())->getText(), 12000);
                    $project->sources()->create([
                        'type'        => 'pdf',
                        'label'       => $pdfFile->getClientOriginalName(),
                        'raw_content' => $text,
                        'status'      => 'parsed',
                    ]);
                } catch (\Throwable $e) {
                    $project->sources()->create([
                        'type'   => 'pdf',
                        'label'  => $pdfFile->getClientOriginalName(),
                        'status' => 'failed',
                        'note'   => 'Could not extract text from PDF.',
                    ]);
                }
            }
        }

        $links = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['links'] ?? '')));
        foreach ($links as $url) {
            try {
                $res = Http::timeout(5)
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; BusinessSiteBot/1.0)'])
                    ->get($url);

                $body = $res->body();
                $blocked = $res->status() === 403 || $res->status() === 429 || str_contains(strtolower($body), 'login');

                if ($blocked || $res->failed()) {
                    $project->sources()->create([
                        'type'   => 'url',
                        'label'  => $url,
                        'status' => 'blocked',
                        'note'   => 'Site blocked direct scraping (HTTP ' . $res->status() . '). Falling back to public web search.',
                    ]);
                } else {
                    $cleanText = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($body))), 8000);
                    $project->sources()->create([
                        'type'        => 'url',
                        'label'       => $url,
                        'raw_content' => $cleanText,
                        'status'      => 'parsed',
                    ]);
                }
            } catch (\Throwable $e) {
                $project->sources()->create([
                    'type'   => 'url',
                    'label'  => $url,
                    'status' => 'blocked',
                    'note'   => 'Connection blocked or timed out; using web search fallback.',
                ]);
            }
        }

        if (!empty($data['notes'])) {
            $project->sources()->create([
                'type'        => 'notes',
                'label'       => 'Owner Notes / Price List',
                'raw_content' => Str::limit($data['notes'], 8000),
                'status'      => 'parsed',
            ]);
        }

        return $this->runAnalysis($project, $gemini);
    }

    public function retryGeneration(Project $project, GeminiService $gemini)
    {
        return $this->runAnalysis($project, $gemini);
    }

    private function runAnalysis(Project $project, GeminiService $gemini)
    {
        $compiled = $project->sources()
            ->where('status', 'parsed')
            ->get()
            ->map(fn ($s) => "\n{$s->raw_content}")
            ->implode("\n\n");

        try {
            $result = $gemini->extractAndVerify($project->business_name, $project->city, $compiled);

            $project->update([
                'candidate_businesses' => $result['matching_businesses'] ?? [],
                'verified_facts'       => $result['verified_facts'] ?? [],
            ]);

            $project->conflicts()->delete();
            foreach (($result['conflicts'] ?? []) as $conflict) {
                $project->conflicts()->create([
                    'field'    => $conflict['field'] ?? 'detail',
                    'question' => $conflict['question'] ?? 'Please clarify this detail:',
                    'options'  => $conflict['options'] ?? [],
                ]);
            }

            if (count($project->candidate_businesses ?? []) > 1 || $project->conflicts()->count() > 0) {
                return redirect()->route('projects.review', $project);
            }

            $sections = $gemini->generateWebsite($project->verified_facts ?? []);
            $project->update(['sections' => $sections, 'status' => 'draft']);

            return redirect()->route('projects.edit', $project);
        } catch (\Throwable $e) {
            return redirect()->route('projects.review', $project)->with('ai_error', $e->getMessage());
        }
    }

    public function review(Project $project)
    {
        $project->load(['sources', 'conflicts']);
        return view('projects.review', compact('project'));
    }

    public function resolve(Request $request, Project $project, GeminiService $gemini)
    {
        $facts = $project->verified_facts ?? [];

        if ($request->filled('selected_business_address')) {
            $facts['address'] = $request->input('selected_business_address');
        }

        foreach ($project->conflicts as $conflict) {
            $answer = $request->input("conflict_custom_{$conflict->id}") ?: $request->input("conflict_{$conflict->id}");
            if ($answer !== null && $answer !== '') {
                $conflict->update(['resolved_value' => $answer, 'is_resolved' => true]);
                $facts[$conflict->field] = $answer;
            }
        }

        $project->update(['verified_facts' => $facts]);

        try {
            $sections = $gemini->generateWebsite($facts);
            $project->update(['sections' => $sections, 'status' => 'draft']);
            return redirect()->route('projects.edit', $project);
        } catch (\Throwable $e) {
            return back()->with('ai_error', $e->getMessage());
        }
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function updateSection(Request $request, Project $project, string $section)
    {
        $sections = $project->sections ?? [];
        $sections[$section] = array_merge($sections[$section] ?? [], $request->input('data', []));
        $project->update(['sections' => $sections]);

        return back()->with('saved', ucfirst($section) . ' section saved.');
    }

    public function regenerateSection(Request $request, Project $project, string $section, GeminiService $gemini)
    {
        $sections = $project->sections ?? [];
        try {
            $updated = $gemini->regenerateSection(
                $section,
                $project->verified_facts ?? [],
                $sections[$section] ?? [],
                (string) $request->input('instruction', '')
            );
            $sections[$section] = $updated;
            $project->update(['sections' => $sections]);
            return back()->with('saved', ucfirst($section) . ' regenerated with AI.');
        } catch (\Throwable $e) {
            return back()->with('ai_error', $e->getMessage());
        }
    }

    public function publish(Project $project)
    {
        $project->update(['status' => 'published']);
        return redirect()->route('projects.public', $project->slug);
    }

    public function publicSite(string $slug)
    {
        $project = Project::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('projects.public', compact('project'));
    }
}