<?php

namespace App\Http\Controllers\TourGuide;

use App\Http\Controllers\Controller;
use App\Models\TourGuide;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ManageTourGuideController extends Controller
{
    public function index(Request $request)
    {
        $query = TourGuide::where('user_id', Auth::id());

        if ($request->filled('search')) $query->where('name', 'like', "%{$request->search}%");
        if ($request->filled('category')) $query->where('category', $request->category);

        $guides = $query->latest()->paginate(10);
        $categories = TourGuide::where('user_id', Auth::id())->distinct()->pluck('category');

        if ($request->ajax()) return response()->json(['html' => view('tourGuide.guides.partials.table', compact('guides'))->render()]);
        return view('tourGuide.guides.index', compact('guides', 'categories'));
    }

    public function create()
    {
        $categories = ['Hiking', 'City Tour', 'Cultural', 'Culinary', 'Adventure'];
        return view('tourGuide.guides.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'boolean',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) $validated['image'] = $request->file('image')->store('tour_guides', 'public');

        $guide = TourGuide::create($validated);
        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Tour guide berhasil ditambahkan', 'guide' => $guide]);
        return redirect()->route('tourGuide.guides.index')->with('success', 'Tour guide berhasil ditambahkan');
    }

    public function show(TourGuide $tourGuide)
    {
        if ($tourGuide->user_id !== Auth::id()) abort(403);
        $tourGuide->load('reviews.user');
        $totalBooked = OrderItem::where('service_type', 'tour_guide')->where('service_id', $tourGuide->id)->sum('quantity');
        $totalRevenue = OrderItem::where('service_type', 'tour_guide')->where('service_id', $tourGuide->id)->sum('subtotal');
        return view('tourGuide.guides.show', compact('tourGuide', 'totalBooked', 'totalRevenue'));
    }

    public function edit(TourGuide $tourGuide)
    {
        if ($tourGuide->user_id !== Auth::id()) abort(403);
        $categories = ['Hiking', 'City Tour', 'Cultural', 'Culinary', 'Adventure'];
        if (request()->ajax()) return response()->json(['tourGuide' => $tourGuide, 'categories' => $categories]);
        return view('tourGuide.guides.edit', compact('tourGuide', 'categories'));
    }

    public function update(Request $request, TourGuide $tourGuide)
    {
        if ($tourGuide->user_id !== Auth::id()) abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            if ($tourGuide->image && !str_starts_with($tourGuide->image, 'http') && Storage::disk('public')->exists($tourGuide->image)) {
                Storage::disk('public')->delete($tourGuide->image);
            }
            $validated['image'] = $request->file('image')->store('tour_guides', 'public');
        }

        $tourGuide->update($validated);
        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Tour guide berhasil diupdate', 'tourGuide' => $tourGuide]);
        return redirect()->route('tourGuide.guides.index')->with('success', 'Tour guide berhasil diupdate');
    }

    public function destroy(TourGuide $tourGuide)
    {
        if ($tourGuide->user_id !== Auth::id()) abort(403);
        if ($tourGuide->image && !str_starts_with($tourGuide->image, 'http') && Storage::disk('public')->exists($tourGuide->image)) {
            Storage::disk('public')->delete($tourGuide->image);
        }
        $tourGuide->delete();
        if (request()->ajax()) return response()->json(['success' => true, 'message' => 'Tour guide berhasil dihapus']);
        return redirect()->route('tourGuide.guides.index')->with('success', 'Tour guide berhasil dihapus');
    }
}
