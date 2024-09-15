<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Professionalcategory; // Model for the professional categories
use Illuminate\Support\Facades\Storage;

class ProfessionalCategoryController extends Controller
{
    // Index method to show the list of professional categories
    public function index()
    {
        $data['professional_categories'] = Professionalcategory::all();
        return view('admin.professional_category.index', $data);
    }

    // Show the form to create a new professional category
    public function create()
    {
        return view('admin.professional_category.create');
    }

    // Store a new professional category in the database
    public function store(Request $request)
    {
        // Validate form data
        $request->validate([
            'professional_category_name' => 'required|string|max:255',
            'professional_category_name_german' => 'nullable|string|max:255',
            'professional_category_name_italian' => 'nullable|string|max:255',
            'professional_category_name_french' => 'nullable|string|max:255',
            'professional_category_name_spanish' => 'nullable|string|max:255',
            'professional_category_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
        ]);

        
        // Create and save the professional category
        $category = new Professionalcategory();
        $category->professional_category_name = $request->professional_category_name;
        $category->professional_category_name_german = $request->professional_category_name_german;
        $category->professional_category_name_italian = $request->professional_category_name_italian;
        $category->professional_category_name_french = $request->professional_category_name_french;
        $category->professional_category_name_spanish = $request->professional_category_name_spanish;

        if ($request->hasFile('professional_category_image')){

            $path = 'images/professional_category_image';
            $img = $request->file('professional_category_image');
            $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
            $img->move($path,$file_name);

            if ($category->category_image != null && file_exists($category->category_image)){
                unlink($category->category_image);
            }

            $category->category_image = $path .'/'. $file_name;

        }

        $category->save();

        return redirect()->route('admin.professional_category.index')->with('success', 'Professional category created successfully.');
    }

    // Show the form to edit an existing professional category
    public function edit($id)
    {
        $professionalCategory = Professionalcategory::findOrFail($id);
        return view('admin.professional_category.edit', compact('professionalCategory'));
    }
    

    // Update an existing professional category
    public function update(Request $request, $id)
    {
        // Validate form data
        $request->validate([
            'professional_category_name' => 'required|string|max:255',
            'professional_category_name_german' => 'nullable|string|max:255',
            'professional_category_name_italian' => 'nullable|string|max:255',
            'professional_category_name_french' => 'nullable|string|max:255',
            'professional_category_name_spanish' => 'nullable|string|max:255',
            'professional_category_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
        ]);

        $category = Professionalcategory::findOrFail($id);

        

        // Update the category fields
        $category->professional_category_name = $request->professional_category_name;
        $category->professional_category_name_german = $request->professional_category_name_german;
        $category->professional_category_name_italian = $request->professional_category_name_italian;
        $category->professional_category_name_french = $request->professional_category_name_french;
        $category->professional_category_name_spanish = $request->professional_category_name_spanish;

        if ($request->hasFile('professional_category_image')){

            $path = 'images/professional_category_image';
            $img = $request->file('professional_category_image');
            $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
            $img->move($path,$file_name);

            if ($category->category_image != null && file_exists($category->category_image)){
                unlink($category->category_image);
            }

            $category->category_image = $path .'/'. $file_name;

        }

        $category->save();

        
        return redirect()->route('admin.professional_category.index')->with('success', 'Professional category updated successfully.');
    }

    // Delete an existing professional category
    public function delete($id)
    {
        $category = Professionalcategory::findOrFail($id);

        // Delete the image if exists
        if ($category->category_image) {
            Storage::disk('public')->delete($category->category_image);
        }

        // Delete the category
        $category->delete();

        return redirect()->route('admin.professional_category.index')->with('success', 'Professional category deleted successfully.');
    }
}
