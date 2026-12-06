<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => DB::table('categories')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        DB::table('categories')->insert($this->validated($request));

        return redirect()->route('admin.categories.index')->with('status', 'Category Inserted Successfully');
    }

    public function edit(int $id): View
    {
        return view('admin.categories.edit', ['category' => $this->find($id)]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->find($id);
        DB::table('categories')->where('id', $id)->update($this->validated($request));

        return redirect()->route('admin.categories.index')->with('status', 'Category Updated Successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::table('categories')->where('id', $id)->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category Deleted Successfully');
    }

    private function find(int $id): object
    {
        return DB::table('categories')->where('id', $id)->first() ?? abort(404);
    }

    /** Trending and status are checkboxes: stored as '1' or '0', as before. */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        return $data + [
            'trending' => $request->boolean('trending') ? '1' : '0',
            'status' => $request->boolean('status') ? '1' : '0',
        ];
    }
}
