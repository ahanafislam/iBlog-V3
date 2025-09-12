<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with('parent')->latest()->paginate(10);

        return view('dashboard.categories.index', [
            "categories" => $categories
        ]);
    }

    public function create(): View
    {
        $categories = Category::whereNull('parent_id')
            ->orderBy('title', 'asc')
            ->get();

        return view('dashboard.categories.create', [
            "categories" => $categories
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|unique:categories,title|min:2',
            'slug' => 'required|unique:categories,slug',
            'parent_id' => 'nullable',
            'description' => 'required|min:10'
        ]);

        Category::create($validatedData);

        return redirect('/dashboard/categories')
            ->with("message", [
                "type" => "success",
                "text" => "Category Has Been Added Successfully!"
            ]);
    }

    public function edit(Category $category): View
    {
        $categories = Category::orderBy('title', 'asc')->get();

        return view('dashboard.categories.edit', [
            'categories' => $categories,
            'category' => $category
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => ['required', 'min:2', Rule::unique('categories')->ignore($category->id)],
            'slug' => ['required', Rule::unique('categories')->ignore($category->id)],
            'parent_id' => 'nullable',
            'description' => 'required|min:10'
        ]);

        $category->update($validatedData);

        return redirect('/dashboard/categories')
            ->with("message", [
                "type" => "success",
                "text" => "Category Has Been Updated Successfully!"
            ]);
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->posts()->count() > 0) {
            return redirect('/dashboard/categories')
                ->with("message", [
                    "type" => "error",
                    "text" => "Cannot delete a category that has posts assigned to it."
                ]);
        }

        $category->delete();

        return redirect('/dashboard/categories')
            ->with("message", [
                "type" => "success",
                "text" => "Category Has Been Deleted Successfully!"
            ]);
    }
}
