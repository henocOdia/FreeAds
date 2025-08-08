<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $advertisements = Advertisement::with('user')
            ->active()
            ->latest()
            ->paginate(12);
        
        return view('advertisements.index', compact('advertisements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('advertisements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
            'category' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('advertisements', 'public');
            $data['image'] = $imagePath;
        }

        Advertisement::create($data);

        return redirect()->route('advertisements.index')
            ->with('success', 'Annonce créée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $advertisement = Advertisement::with('user')->findOrFail($id);
        return view('advertisements.show', compact('advertisement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $advertisement = Advertisement::findOrFail($id);
        
        if ($advertisement->user_id !== Auth::id()) {
            abort(403);
        }

        return view('advertisements.edit', compact('advertisement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $advertisement = Advertisement::findOrFail($id);
        
        if ($advertisement->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
            'category' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($advertisement->image) {
                Storage::disk('public')->delete($advertisement->image);
            }
            
            $imagePath = $request->file('image')->store('advertisements', 'public');
            $data['image'] = $imagePath;
        }

        $advertisement->update($data);

        return redirect()->route('advertisements.show', $advertisement)
            ->with('success', 'Annonce mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $advertisement = Advertisement::findOrFail($id);
        
        if ($advertisement->user_id !== Auth::id()) {
            abort(403);
        }

        if ($advertisement->image) {
            Storage::disk('public')->delete($advertisement->image);
        }

        $advertisement->delete();

        return redirect()->route('advertisements.index')
            ->with('success', 'Annonce supprimée avec succès !');
    }

    /**
     * Display user's advertisements
     */
    public function myAdvertisements()
    {
        $user = Auth::user();
        $advertisements = $user->advertisements()->latest()->paginate(10);
        return view('advertisements.my-advertisements', compact('advertisements'));
    }
}
