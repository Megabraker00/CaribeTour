<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Legal;
use App\Models\Status;
use App\Support\RichHtml;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function index(): View
    {
        return view('admin.legal.index');
    }

    public function create(): View
    {
        return view('admin.legal.create', [
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['created_user_id'] = auth()->id();

        Legal::create($validated);

        return redirect()
            ->route('admin.legal.index')
            ->with('success', 'Documento creado correctamente.');
    }

    public function show(Legal $legal): View
    {
        $legal->load(['statusRecord', 'createdUser']);

        return view('admin.legal.show', ['document' => $legal]);
    }

    public function edit(Legal $legal): View
    {
        return view('admin.legal.edit', [
            'document' => $legal,
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(Request $request, Legal $legal): RedirectResponse
    {
        $legal->update($this->validated($request, $legal));

        return redirect()
            ->route('admin.legal.show', $legal)
            ->with('success', 'Documento actualizado correctamente.');
    }

    public function destroy(Legal $legal): RedirectResponse
    {
        $legal->delete();

        return redirect()
            ->route('admin.legal.index')
            ->with('success', 'Documento eliminado correctamente.');
    }

    private function statuses()
    {
        return Status::query()
            ->where('statusable', Legal::class)
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Legal $legal = null): array
    {
        $request->merge([
            'content' => RichHtml::clean($request->input('content')),
        ]);

        if (!$request->filled('slug') && $request->filled('name')) {
            $request->merge(['slug' => Str::slug($request->string('name'))]);
        }

        $slugUnique = Rule::unique('legal', 'slug');
        if ($legal) {
            $slugUnique = $slugUnique->ignore($legal->id);
        }

        return $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugUnique],
            'content' => 'required|string',
            'status_id' => [
                'required',
                'integer',
                Rule::exists('statuses', 'id')->where('statusable', Legal::class),
            ],
        ], [
            'name.required' => 'El título es obligatorio.',
            'slug.required' => 'El slug es obligatorio.',
            'slug.regex' => 'El slug solo puede tener minúsculas, números y guiones.',
            'content.required' => 'El contenido es obligatorio.',
            'status_id.required' => 'Selecciona un estado.',
        ]);
    }
}
