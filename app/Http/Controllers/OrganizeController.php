<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('organize', [
            'categories' => $user->categories()->withCount(['tasks as open_count' => fn ($q) => $q->open()])->orderBy('name')->get(),
            'tags' => $user->tags()->withCount('tasks')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'color' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $request->user()->categories()->firstOrCreate(
            ['name' => $validated['name']],
            ['color' => $validated['color']]
        );

        return back()->with('status', 'Category saved.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $this->own($request, $category);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'color' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $category->update($validated);

        return back()->with('status', 'Category updated.');
    }

    public function destroyCategory(Request $request, Category $category)
    {
        $this->own($request, $category);

        $category->delete();

        return back()->with('status', 'Category removed. Its tasks are now uncategorised.');
    }

    public function storeTag(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:40',
                Rule::unique('tags')->where('user_id', $request->user()->id),
            ],
        ]);

        $request->user()->tags()->create($validated);

        return back()->with('status', 'Tag added.');
    }

    public function destroyTag(Request $request, Tag $tag)
    {
        $this->own($request, $tag);

        $tag->delete();

        return back()->with('status', 'Tag removed.');
    }

    private function own(Request $request, Category|Tag $model): void
    {
        abort_unless($model->user_id === $request->user()->id, 404);
    }
}
