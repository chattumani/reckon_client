<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManagementTeam;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\Blog;
use App\Models\Career;
use App\Models\Media;
use App\Mail\ContactMail;
use App\Models\Contact;
use App\Models\CareerApplication;
use App\Models\PdfDownload;
use Illuminate\Support\Facades\Response;
use App\Models\Gallery;

class ReckonProductController extends Controller
{
    public function home()
    {
		$products = ProductCategory::all();
        //return view('reckon_product.home');
		return view('reckon_product.home', compact('products'));
    }

	  public function about()
	{
		$products = ProductCategory::all();

		
		$teamMembers = ManagementTeam::where('status', 1)->get();

		return view('reckon_product.about', compact('products', 'teamMembers'));
	}


	   public function management()
	{
		$teamMembers = ManagementTeam::all(); 
		return view('reckon_product.management', compact('teamMembers'));
	}

	public function products(Request $request, $slug = null)
	{
		if ($slug) {
			$category = ProductCategory::where('slug', $slug)->firstOrFail();
			$search = $request->input('search');

		   $products = $category->products()
		->where('status', 1)   // ← Only active subproducts
		->when($search, function ($q) use ($search) {
			$q->where(function ($subQuery) use ($search) {
				$subQuery->where('product_name', 'LIKE', "%$search%")
						  ->orWhere('summary', 'LIKE', "%$search%");
			});
		})
		->get();


			return view('reckon_product.product_detail', compact('category', 'products', 'search'));
		}

		$products = ProductCategory::all();
		return view('reckon_product.products', compact('products'));
	}


		public function compliance()
	{
		return view('reckon_product.compliance');
	}

	public function humanResource()
	{
		return view('reckon_product.human_resource');
	}

	public function csrInitiatives()
	{
		return view('reckon_product.csr_initiatives');
	}
		public function achievements()
	{
		return view('reckon_product.achievements');
	}

	public function voiceOfCustomer()
	{
		return view('reckon_product.voice_of_customer');
	}

	public function newsUpdates()
	{
		return view('reckon_product.news_updates');
	}
	public function upcomingEvents()
{
    $events = \App\Models\Event::where('status', 1)
                ->orderBy('event_date', 'asc')
                ->get();

    return view('reckon_product.upcoming_events', compact('events'));
}


	public function newsletter()
	{
		return view('reckon_product.newsletter');
	}

	public function blogs()
	{
		
		$blogs = Blog::where('status', 'Active')->orderBy('created_at', 'desc')->get();
		return view('reckon_product.blogs', compact('blogs'));
	}
	public function blogDetail($id)
{
    $blog = Blog::where('status', 'Active')->findOrFail($id);
    return view('reckon_product.blog_detail', compact('blog'));
}
	public function contact()
	{
		return view('reckon_product.contact');
	}

	public function submitContact(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:100',
        'email' => 'required|email',
        'message' => 'required|string|max:1000',
        'g-recaptcha-response' => 'required|captcha'
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

   
    Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
        'ip_address' => $request->ip(),
    ]);

    
    Mail::to('manish.chturvedi@gmail.com')
        ->send(new ContactMail($request->all()));

    return back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
}


	public function careers()
	{
		// Fetch only Active openings
		$careers = Career::where('status', 'Active')->orderBy('created_at', 'desc')->get();

		return view('reckon_product.careers', compact('careers'));
	}
		public function submitCareer(Request $request)
{
    // ✅ Validate
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email',
        'position' => 'required|string|max:100',
        'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'g-recaptcha-response' => 'required|captcha',
    ]);

    // ✅ Upload Resume
    $uploadPath = public_path('uploads/resumes');
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $file = $request->file('resume');
    $fileName = time() . '_' . $file->getClientOriginalName();
    $file->move($uploadPath, $fileName);

    // ✅ SAVE TO DATABASE
    CareerApplication::create([
        'name'       => $request->name,
        'email'      => $request->email,
        'position'   => $request->position,
        'resume'     => 'uploads/resumes/' . $fileName,
        'ip_address' => $request->ip(),
    ]);

    return redirect()->back()
        ->with('success', 'Your application has been submitted successfully!');
}


	public function mediaCentre()
{
    // Only active media, newest first
    $media = Media::where('status', 1)->orderBy('published_date', 'desc')->get();

    return view('reckon_product.media_centre', compact('media'));
}
public function gallery()
{
    $categories = []; 

    $images = Gallery::where('status', 1)->orderBy('id', 'DESC')->get();

    return view('reckon_product.gallery', compact('categories', 'images'));
}

public function downloadPdf(Request $request)
{
    $request->validate([
        'name'   => 'required|string|max:100',
        'email'  => 'required|email',
        'mobile' => 'required|digits_between:10,15',
        'pdf'    => 'required|string',
        'slug'   => 'required|string',
    ]);

    // ✅ Save lead
    PdfDownload::create([
        'name'         => $request->name,
        'email'        => $request->email,
        'mobile'       => $request->mobile,
        'product_slug' => $request->slug,
        'pdf_name'     => $request->pdf,
        'ip_address'   => $request->ip(),
    ]);

    // ✅ Download PDF
    $path = public_path('reckon_product/pdfs/' . $request->pdf);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->download($path);
}

}
