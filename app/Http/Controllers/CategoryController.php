<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    /**
     * @var CategoryService
     */
    protected CategoryService $categoryService;

    /**
     * DummyModel Constructor
     *
     * @param CategoryService $categoryService
     *
     */
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $categories = $this->categoryService->getAll();
        return view('categories.index', compact('categories'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('categories.create');
    }

    public function store(CategoryRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->categoryService->save($request->validated());
        return redirect()->route('categories.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $category = $this->categoryService->getById($id);
        return view('categories.show', compact('category'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $category = $this->categoryService->getById($id);
        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->categoryService->update($request->validated(), $id);
        return redirect()->route('categories.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->categoryService->deleteById($id);
        return redirect()->route('categories.index')->with('success', 'Deleted successfully');
    }
}
