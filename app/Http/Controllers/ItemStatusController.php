<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemConditionPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ItemStatusController extends Controller
{
    /**
     * Show the form for updating item status
     */
    public function edit(Item $item)
    {
        Gate::authorize('manage-items');

        $statuses = Item::getStatuses();

        return view('items.status-edit', compact('item', 'statuses'));
    }

    /**
     * Update the item status with optional photo and notes
     */
    public function update(Request $request, Item $item)
    {
        Gate::authorize('manage-items');

        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', Item::getStatuses())],
            'notes' => ['nullable', 'string'],
            'condition_photo' => ['nullable', 'image', 'max:2048'], // 2MB max
        ]);

        $oldStatus = $item->status;
        
        // Update item status
        $item->status = $validated['status'];
        $item->updated_by = auth()->id();
        $item->save();

        // Create condition photo record if photo uploaded
        if ($request->hasFile('condition_photo')) {
            $photoPath = $request->file('condition_photo')->store('condition-photos', 'public');

            ItemConditionPhoto::create([
                'item_id' => $item->id,
                'photo_path' => $photoPath,
                'status' => $validated['status'],
                'notes' => $validated['notes'],
                'uploaded_by' => auth()->id(),
            ]);
        }

        // Log the status change
        logActivity(
            'status_changed',
            'mengubah status dari "' . translateStatus($oldStatus) . '" ke "' . translateStatus($validated['status']) . '" untuk barang: ' . $item->name,
            $item,
            [
                'old_status' => $oldStatus,
                'new_status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return redirect()->route('items.show', $item)
            ->with('success', 'Item status updated successfully.');
    }
}
