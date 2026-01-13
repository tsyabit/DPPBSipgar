<?php

namespace App\Http\Controllers\PenyediaPenginapan;

use App\Http\Controllers\Controller;
use App\Models\Penginapan;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ManagePenginapanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penginapan::where('user_id', operator: Auth::id());

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $penginapans = $query->latest()->paginate(10);
        $categories = Penginapan::where('user_id', Auth::id())->distinct()->pluck('category');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('penyediaPenginapan.penginapans.partials.table', compact('penginapans'))->render(),
            ]);
        }

        return view('penyediaPenginapan.penginapans.index', compact('penginapans', 'categories'));
    }

    public function create()
    {
        $categories = ['Hotel', 'Guest House', 'Homestay', 'Vila', 'Losmen', 'Hostel'];
        return view('penyediaPenginapan.penginapans.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'boolean',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('penginapans', 'public');
        }

        $penginapan = Penginapan::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Penginapan berhasil ditambahkan', 'penginapan' => $penginapan]);
        }

        return redirect()->route('penyediaPenginapan.penginapans.index')->with('success', 'Penginapan berhasil ditambahkan');
    }

    public function show(Penginapan $penginapan)
    {
        if ($penginapan->user_id !== Auth::id()) abort(403);

        $penginapan->load('rooms', 'reviews.user');

        $totalBookings = OrderItem::where(function($q) use ($penginapan) {
            $q->where('service_type', 'penginapan')->where('service_id', $penginapan->id)
              ->orWhere(function($q2) use ($penginapan) {
                  $q2->where('service_type', 'kamar')->whereIn('service_id', $penginapan->rooms->pluck('id'));
              });
        })->count();

        return view('penyediaPenginapan.penginapans.show', compact('penginapan', 'totalBookings'));
    }

    public function edit(Penginapan $penginapan)
    {
        if ($penginapan->user_id !== Auth::id()) abort(403);
        $categories = ['Hotel', 'Guest House', 'Homestay', 'Vila', 'Losmen', 'Hostel'];
        if (request()->ajax()) return response()->json(['penginapan' => $penginapan, 'categories' => $categories]);
        return view('penyediaPenginapan.penginapans.edit', compact('penginapan', 'categories'));
    }

    public function update(Request $request, Penginapan $penginapan)
    {
        if ($penginapan->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($penginapan->image && !str_starts_with($penginapan->image, 'http') && Storage::disk('public')->exists($penginapan->image)) {
                Storage::disk('public')->delete($penginapan->image);
            }
            $validated['image'] = $request->file('image')->store('penginapans', 'public');
        }

        $penginapan->update($validated);

        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Penginapan berhasil diupdate', 'penginapan' => $penginapan]);
        return redirect()->route('penyediaPenginapan.penginapans.index')->with('success', 'Penginapan berhasil diupdate');
    }

    public function destroy(Penginapan $penginapan)
    {
        if ($penginapan->user_id !== Auth::id()) abort(403);
        if ($penginapan->image && !str_starts_with($penginapan->image, 'http') && Storage::disk('public')->exists($penginapan->image)) {
            Storage::disk('public')->delete($penginapan->image);
        }
        $penginapan->delete();
        if (request()->ajax()) return response()->json(['success' => true, 'message' => 'Penginapan berhasil dihapus']);
        return redirect()->route('penyediaPenginapan.penginapans.index')->with('success', 'Penginapan berhasil dihapus');
    }
}
