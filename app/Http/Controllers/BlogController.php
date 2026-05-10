<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::latest('published_date')->latest()->paginate(9);
        $categories = Blog::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->merge(['Admit Card', 'Result'])
            ->unique()
            ->sort()
            ->values();

        return view('frontend.index', compact('blogs', 'categories'));
    }

    public function filter(Request $request): JsonResponse
    {
        $blogs = Blog::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->where('category', $request->string('category')->toString());
            })
            ->when($request->filled('date'), function ($query) use ($request): void {
                $query->whereDate('published_date', $request->date('date')->format('Y-m-d'));
            })
            ->latest('published_date')
            ->latest()
            ->get();

        return response()->json([
            'html' => view('frontend._blog_cards', compact('blogs'))->render(),
            'count' => $blogs->count(),
        ]);
    }

    public function show(Blog $blog): View
    {
        return view('frontend.show', compact('blog'));
    }
}
