<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $tags = Tag::withCount('products')->orderBy('id', 'desc')->paginate(10);

        return view('tags.index', compact('tags'));
    }

    public function create(): View
    {
        return view('tags.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:tags,name'],
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.rand(10, 99);
        Tag::create($validated);

        return redirect()->route('tags.index')->with('success', 'Тег успішно створено!');
    }

    public function show(Tag $tag): View
    {
        $tag->load('products');

        return view('tags.show', compact('tag'));
    }

    public function edit(Tag $tag): View
    {
        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', Rule::unique('tags', 'name')->ignore($tag->id)],
        ]);

        $tag->update($validated);

        return redirect()->route('tags.index')->with('success', 'Тег успішно оновлено!');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()->route('tags.index')->with('success', 'Тег видалено!');
    }
}
