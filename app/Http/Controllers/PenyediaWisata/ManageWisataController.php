<?php

namespace App\Http\Controllers\PenyediaWisata;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ManageWisataController extends Controller
{
    public function index(Request $request)
    {
        $query = Wisata::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $wisatas = $query->latest()->paginate(10);
        $categories = Wisata::where('user_id', Auth::id())
            ->distinct()
            ->pluck('category');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('penyediaWisata.partials.table', compact('wisatas'))->render(),
            ]);
        }

        return view('penyediaWisata.index', compact('wisatas', 'categories'));
    }

    public function create()
    {
        $categories = ['Alam', 'Budaya', 'Edukasi', 'Rekreasi', 'Kuliner', 'Religi'];

        return view('penyediaWisata.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'price_type' => 'nullable|string|max:50',
            'quota' => 'required|integer|min:0',
            'location' => 'nullable|string|max:255',
            'opening_info' => 'nullable|string',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'boolean',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('wisatas', 'public');
        }

        $wisata = Wisata::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Wisata berhasil ditambahkan',
                'wisata' => $wisata
            ]);
        }

        return redirect()->route('penyediaWisata.wisatas.index')->with('success', 'Wisata berhasil ditambahkan');
    }

    public function show(Wisata $wisata)
    {
        // Ensure penyedia only views their own wisata
        if ($wisata->user_id !== Auth::id()) {
            abort(403);
        }

        $orderItems = OrderItem::where('service_type', 'wisata')
            ->where('service_id', $wisata->id)
            ->whereHas('order', fn ($q) =>
                $q->whereIn('status', ['paid', 'completed'])
            )
            ->get();

        $totalPengunjung = $orderItems->sum('quantity');
        $totalPendapatan = $orderItems->sum('subtotal');
        $avgRating = $wisata->reviews()->avg('rating');

        return view('penyedia_wisata.show', compact(
            'wisata',
            'totalPengunjung',
            'totalPendapatan',
            'avgRating'
        ));

        // $wisata->load('reviews.user');

        // // Get sales stats via OrderItem
        // $totalSold = OrderItem::where('service_type', 'wisata')->where('service_id', $wisata->id)->sum('quantity');
        // $totalRevenue = OrderItem::where('service_type', 'wisata')->where('service_id', $wisata->id)->sum('subtotal');
        // $avgRating = $wisata->reviews->avg('rating');

        // return view('penyediaWisata.wisatas.show', compact('wisata', 'totalSold', 'totalRevenue', 'avgRating'));
    }

    public function edit(Wisata $wisata)
    {
        // Ensure penyedia only edits their own wisata
        if ($wisata->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = ['Alam', 'Budaya', 'Edukasi', 'Rekreasi', 'Kuliner', 'Religi'];

        if (request()->ajax()) {
            return response()->json([
                'wisata' => $wisata,
                'categories' => $categories
            ]);
        }

        return view('penyediaWisata.edit', compact('wisata', 'categories'));
    }

    public function update(Request $request, Wisata $wisata)
    {
        if ($wisata->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'price_type' => 'nullable|string|max:50',
            'quota' => 'required|integer|min:0',
            'location' => 'nullable|string|max:255',
            'opening_info' => 'nullable|string',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($wisata->image && Storage::disk('public')->exists($wisata->image)) {
                Storage::disk('public')->delete($wisata->image);
            }
            $validated['image'] = $request->file('image')->store('wisatas', 'public');
        }

        // if ($request->hasFile('image')) {
        //     // Delete old image
        //     if ($wisata->image && !str_starts_with($wisata->image, 'http') && Storage::disk('public')->exists($wisata->image)) {
        //         Storage::disk('public')->delete($wisata->image);
        //     }
        //     $validated['image'] = $request->file('image')->store('wisatas', 'public');
        // }

        $wisata->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Wisata berhasil diupdate',
                'wisata' => $wisata
            ]);
        }

        return redirect()->route('penyediaWisata.index')->with('success', 'Wisata berhasil diupdate');
    }

    public function destroy(Wisata $wisata)
    {
        if ($wisata->user_id !== Auth::id()) {
            abort(403);
        }

        if ($wisata->image && Storage::disk('public')->exists($wisata->image)) {
            Storage::disk('public')->delete($wisata->image);
        }
       
        // if ($wisata->image && !str_starts_with($wisata->image, 'http') && Storage::disk('public')->exists($wisata->image)) {
        //     Storage::disk('public')->delete($wisata->image);
        // }

        $wisata->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Wisata berhasil dihapus']);
        }

        return redirect()->route('penyediaWisata.index')->with('success', 'Wisata berhasil dihapus');
    }
}
