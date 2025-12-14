<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of items with filters
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Item::class);

        $query = Item::with(['category', 'creator']);

        // Search filter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $items = $query->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();
        $statuses = Item::getStatuses();

        return view('items.index', compact('items', 'categories', 'statuses'));
    }

    /**
     * Show the form for creating a new item
     */
    public function create()
    {
        $this->authorize('create', Item::class);

        $categories = Category::orderBy('name')->get();
        $statuses = Item::getStatuses();

        return view('items.create', compact('categories', 'statuses'));
    }

    /**
     * Store a newly created item
     */
    public function store(Request $request)
    {
        $this->authorize('create', Item::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:' . implode(',', Item::getStatuses())],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'], // 2MB max
        ]);

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        $item = Item::create([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'quantity' => $validated['quantity'],
            'status' => $validated['status'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('items.index')
            ->with('success', 'Item created successfully.');
    }

    /**
     * Display the specified item
     */
    public function show(Item $item)
    {
        $this->authorize('view', $item);

        $item->load(['category', 'creator', 'conditionPhotos.uploader']);

        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the item
     */
    public function edit(Item $item)
    {
        $this->authorize('update', $item);

        $categories = Category::orderBy('name')->get();
        $statuses = Item::getStatuses();

        return view('items.edit', compact('item', 'categories', 'statuses'));
    }

    /**
     * Update the specified item
     */
    public function update(Request $request, Item $item)
    {
        $this->authorize('update', $item);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:' . implode(',', Item::getStatuses())],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($item->photo_path) {
                Storage::disk('public')->delete($item->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('items', 'public');
        }

        $item->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'quantity' => $validated['quantity'],
            'status' => $validated['status'],
            'description' => $validated['description'],
            'photo_path' => $validated['photo_path'] ?? $item->photo_path,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('items.index')
            ->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified item
     */
    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        // Delete photo if exists
        if ($item->photo_path) {
            Storage::disk('public')->delete($item->photo_path);
        }

        // Delete condition photos
        foreach ($item->conditionPhotos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Item deleted successfully.');
    }
}
