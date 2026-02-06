<?php

namespace App\Http\Controllers;

use App\Models\FAQCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FAQCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = FAQCategory::ordered()->get();
        return view('faq-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('faq-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (FAQCategory::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        FAQCategory::create($validated);

        return redirect()->route('faq-categories.index')
            ->with('success', 'FAQ category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FAQCategory $faqCategory)
    {
        $faqs = $faqCategory->faqs;
        return view('faq-categories.show', compact('faqCategory', 'faqs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FAQCategory $faqCategory)
    {
        return view('faq-categories.edit', compact('faqCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FAQCategory $faqCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        // Only update slug if name changed
        if ($faqCategory->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']);
            
            // Ensure unique slug
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (FAQCategory::where('slug', $validated['slug'])->where('id', '!=', $faqCategory->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $faqCategory->update($validated);

        return redirect()->route('faq-categories.index')
            ->with('success', 'FAQ category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FAQCategory $faqCategory)
    {
        // Check if category has FAQs
        if ($faqCategory->faqs()->count() > 0) {
            return redirect()->route('faq-categories.index')
                ->with('error', 'Cannot delete category that has FAQs. Please reassign or delete the FAQs first.');
        }

        $faqCategory->delete();

        return redirect()->route('faq-categories.index')
            ->with('success', 'FAQ category deleted successfully.');
    }
}