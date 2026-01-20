<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['category', 'coverImage'])->ordered();

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        $projects = $query->get();

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'details' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'client' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        $originalSlug = $data['slug'];
        $counter = 1;
        while (Project::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter++;
        }

        $project = Project::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Proyecto creado correctamente',
            'data' => $project->load(['category', 'images'])
        ], 201);
    }

    public function show($id)
    {
        $project = Project::with(['category', 'images'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $project
        ]);
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'details' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'client' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'order' => 'integer',
        ]);

        $data = $request->all();

        if ($request->has('title') && $request->title !== $project->title) {
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $counter = 1;
            while (Project::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $data['slug'] = $slug;
        }

        $project->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Proyecto actualizado correctamente',
            'data' => $project->load(['category', 'images'])
        ]);
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Proyecto eliminado correctamente'
        ]);
    }

    public function uploadImages(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $uploadedImages = [];
        $maxOrder = $project->images()->max('order') ?? 0;

        foreach ($request->file('images') as $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('projects/' . $project->id, $filename, 'public');

            $image = $project->images()->create([
                'filename' => $file->getClientOriginalName(),
                'path' => $path,
                'order' => ++$maxOrder,
                'is_cover' => $project->images()->count() === 0,
            ]);

            $uploadedImages[] = $image;
        }

        return response()->json([
            'success' => true,
            'message' => 'Imágenes subidas correctamente',
            'data' => $uploadedImages
        ]);
    }

    public function deleteImage($projectId, $imageId)
    {
        $image = Image::where('project_id', $projectId)
            ->where('id', $imageId)
            ->firstOrFail();

        Storage::disk('public')->delete($image->path);
        
        $wasCover = $image->is_cover;
        $image->delete();

        if ($wasCover) {
            $firstImage = Image::where('project_id', $projectId)
                ->orderBy('order')
                ->first();
            if ($firstImage) {
                $firstImage->update(['is_cover' => true]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Imagen eliminada correctamente'
        ]);
    }

    public function setCoverImage($projectId, $imageId)
    {
        Image::where('project_id', $projectId)
            ->update(['is_cover' => false]);

        $image = Image::where('project_id', $projectId)
            ->where('id', $imageId)
            ->firstOrFail();

        $image->update(['is_cover' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Imagen de portada actualizada'
        ]);
    }

    public function reorderImages(Request $request, $projectId)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*.id' => 'required|exists:images,id',
            'images.*.order' => 'required|integer',
        ]);

        foreach ($request->images as $imageData) {
            Image::where('id', $imageData['id'])
                ->where('project_id', $projectId)
                ->update(['order' => $imageData['order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Orden actualizado correctamente'
        ]);
    }
}