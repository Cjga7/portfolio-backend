<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::first();

        return response()->json([
            'success' => true,
            'data' => $about
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'bio' => 'required|string',
            'bio_short' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'pinterest' => 'nullable|string|max:255',
            'behance' => 'nullable|string|max:255',
        ]);

        $about = About::first();

        if (!$about) {
            $about = About::create($request->all());
        } else {
            $about->update($request->all());
        }

        return response()->json([
            'success' => true,
            'message' => 'Información actualizada correctamente',
            'data' => $about
        ]);
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $about = About::first();

        if (!$about) {
            return response()->json([
                'success' => false,
                'message' => 'Primero debes crear la información del perfil'
            ], 422);
        }

        if ($about->photo) {
            Storage::disk('public')->delete($about->photo);
        }

        $filename = 'profile-' . Str::uuid() . '.' . $request->file('photo')->getClientOriginalExtension();
        $path = $request->file('photo')->storeAs('about', $filename, 'public');

        $about->update(['photo' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Foto actualizada correctamente',
            'data' => $about
        ]);
    }
}