<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    public function index(Request $request)
{
    $query = ProductCategory::query();

    
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('category_name', 'LIKE', "%{$search}%")
              ->orWhere('slug', 'LIKE', "%{$search}%")
              ->orWhere('summary', 'LIKE', "%{$search}%");
        });
    }

    
    $products = $query->latest()->paginate(10);

   
    $products->appends(['search' => $request->input('search')]);

    return view('admin.products.index', compact('products'));
}


    public function create()
    {
        return view('admin.products.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'category_name' => 'required|string|max:255',
        'summary' => 'nullable|string|max:1000',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        'pdf' => 'nullable|mimes:pdf|max:5120',
    ]);

    $data = $request->only(['category_name', 'summary']);
    $data['slug'] = \Str::slug($request->category_name);

    // Handle Image Upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('reckon_product/images/products'), $imageName);
        $data['image'] = $imageName; 
    }

    // Handle PDF Upload
    if ($request->hasFile('pdf')) {
        $pdf = $request->file('pdf');
        $pdfName = time() . '_' . $pdf->getClientOriginalName();
        $pdf->move(public_path('reckon_product/pdfs'), $pdfName);
        $data['pdf'] = $pdfName; 
    }

    \App\Models\ProductCategory::create($data);

    return redirect()->route('admin.products.index')->with('success', 'Product added successfully!');
}

    public function edit($id)
    {
        $product = ProductCategory::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
{
    $product = \App\Models\ProductCategory::findOrFail($id);

    $request->validate([
        'category_name' => 'required|string|max:255',
        'summary' => 'nullable|string|max:1000',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        'pdf' => 'nullable|mimes:pdf|max:5120',
    ]);

    $data = $request->only(['category_name', 'summary']);
    $data['slug'] = \Str::slug($request->category_name);

    // Image Update
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('reckon_product/images/products'), $imageName);
        $data['image'] = $imageName;
    }

    // PDF Update
    if ($request->hasFile('pdf')) {
        $pdf = $request->file('pdf');
        $pdfName = time() . '_' . $pdf->getClientOriginalName();
        $pdf->move(public_path('reckon_product/pdfs'), $pdfName);
        $data['pdf'] = $pdfName;
    }

    $product->update($data);

    return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
}

    public function destroy($id)
    {
        ProductCategory::destroy($id);
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
	public function showByCategory($slug)
	{
		$category = ProductCategory::where('slug', $slug)->firstOrFail();
		// Fetch products related to this category (if you have a product table)
		return view('reckon_product.products', compact('category'));
	}
	
	public function createSubProduct()
{
    $categories = ProductCategory::all();
    return view('admin.products.add-product', compact('categories'));
}

public function storeSubProduct(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:product_categories,id',
        'product_name' => 'required|string|max:255',
        'summary' => 'nullable|string',
        'image' => 'nullable|image',
        'pdf' => 'nullable|mimes:pdf',
    ]);

    $data = $request->only(['category_id', 'product_name', 'summary']);

    // Image Upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('reckon_product/images/products'), $name);
        $data['image'] = $name;
    }

    // PDF Upload
    if ($request->hasFile('pdf')) {
        $file = $request->file('pdf');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('reckon_product/pdfs'), $name);
        $data['pdf'] = $name;
    }

    \App\Models\Product::create($data);

   return redirect()->route('admin.products.index')
                 ->with('success', 'Sub Product added successfully!');

}
public function listSubProducts($id)
{
    $category = ProductCategory::with('products')->findOrFail($id);

    return view('admin.products.subproducts', compact('category'));
}

public function editSubProduct($id)
{
    $product = \App\Models\Product::findOrFail($id);
    $categories = ProductCategory::all();

    return view('admin.products.edit-subproduct', compact('product', 'categories'));
}

public function updateSubProduct(Request $request, $id)
{
    $product = \App\Models\Product::findOrFail($id);

    $data = $request->only(['category_id', 'product_name', 'summary', 'status']);

    // Image update
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('reckon_product/images/products'), $name);
        $data['image'] = $name;
    }

    // PDF update
    if ($request->hasFile('pdf')) {
        $file = $request->file('pdf');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('reckon_product/pdfs'), $name);
        $data['pdf'] = $name;
    }

    $product->update($data);

    // Redirect to: /admin/products/{category_id}/sub-products
    return redirect()->route('admin.products.subproducts', $product->category_id)
                     ->with('success', 'Sub product updated successfully!');
}


public function deleteSubProduct($id)
{
    \App\Models\Product::destroy($id);

    return back()->with('success', 'Sub product deleted!');
}

}
