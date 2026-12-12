<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CategoryController extends Controller
{
    private const ICON_OPTIONS = [
        'door-open',
        'flask-conical',
        'monitor',
        'wifi',
        'wind',
        'projector',
        'arrow-up-down',
        'wrench',
        'tag',
        'layers',
        'building-2',
        'shield-check',
    ];

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Category::class);

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');

        $categories = Category::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name_id', 'like', "%{$search}%")
                        ->orWhere('name_en', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('name_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Category::class);

        return view('admin.categories.create', [
            'iconOptions' => self::ICON_OPTIONS,
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Gate::authorize('create', Category::class);

        Category::create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('status', __('master.categories.created'));
    }

    public function edit(Category $category): View
    {
        Gate::authorize('update', $category);

        return view('admin.categories.edit', [
            'category' => $category,
            'iconOptions' => self::ICON_OPTIONS,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);

        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('status', __('master.categories.updated'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        if ($category->isReferencedByReports()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', __('master.categories.delete_blocked'));
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('status', __('master.categories.deleted'));
    }
}
