<?php

namespace App\Http\Controllers;

use App\FAQ;
use App\Models\FAQCategory;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = FAQ::with('category')->get(); // Changed from $faqs to $faq
        $categories = FAQCategory::active()->ordered()->get();
        return view('faq.index', compact('faqs', 'categories')); // Updated variable name
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = FAQCategory::active()->ordered()->get();
        return view('faq.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'faq_category_id' => 'required|exists:faq_categories,id' // Changed from 'nullable' to 'required'
        ]);

        FAQ::create($validated);

        return redirect()->route('faq.index')
            ->with('success', 'FAQ created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FAQ $faq)
    {
        $categories = FAQCategory::active()->ordered()->get();
        return view('faq.edit', compact('faq', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FAQ $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'faq_category_id' => 'required|exists:faq_categories,id' // Changed from 'nullable' to 'required'
        ]);

        $faq->update($validated);

        return redirect()->route('faq.index')
            ->with('success', 'FAQ updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FAQ $faq)
    {
        $faq->delete();

        return redirect()->route('faq.index')
            ->with('success', 'FAQ deleted successfully.');
    }
}

/*

namespace App\Http\Controllers;

use App\FAQ;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        $faq = FAQ::all();
        return view('faq.index', compact('faq'));
    }

    public function create()
    {
        return view('faq.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'bail|required',
            'answer' => 'bail|required'
        ]);
        $reqData = $request->all();
        FAQ::create($reqData);
        return redirect()->route('faq.index')->withStatus(__('FAQ added successfully.'));
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $faq = FAQ::findOrFail($id);
        return view('faq.edit', compact('faq'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'question' => 'bail|required',
            'answer' => 'bail|required'
        ]);
        $faq = FAQ::findOrFail($id);
        $reqData = $request->all();
        $faq->update($reqData);
        return redirect()->route('faq.index')->withStatus(__('FAQ updated successfully.'));
    }

    public function destroy($id)
    {
        $faq = FAQ::findOrFail($id);
        $faq->delete();
        return redirect()->route('faq.index')->withStatus(__('FAQ deleted successfully.'));
    }
}*/