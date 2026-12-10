<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = $request->user()
            ->categories()
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'icon' => ['required', 'string', 'max:40'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $request->user()->categories()->create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['name'], $request->user()->id),
        ]);

        return Redirect::route('categories.index')
            ->with('status', 'Category created.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeOwner($request, $category);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'icon' => ['required', 'string', 'max:40'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $category->update([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['name'], $request->user()->id, $category->id),
        ]);

        return Redirect::route('categories.index')
            ->with('status', 'Category updated.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeOwner($request, $category);

        $category->delete();

        return Redirect::route('categories.index')
            ->with('status', 'Category deleted.');
    }

    private function authorizeOwner(Request $request, Category $category): void
    {
        abort_unless($category->user_id === $request->user()->id, 404);
    }

    private function uniqueSlug(string $name, int $userId, ?int $ignoreCategoryId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $suffix = 2;

        while (Category::where('user_id', $userId)
            ->where('slug', $slug)
            ->when($ignoreCategoryId, fn ($query, $id) => $query->whereKeyNot($id))
            ->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
