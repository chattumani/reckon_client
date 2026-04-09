<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReckonProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\ManagementAdminController;
use App\Http\Controllers\Admin\BlogAdminController;
use App\Http\Controllers\Admin\CareerAdminController;
use App\Http\Controllers\Admin\MediaAdminController;
use App\Http\Controllers\Admin\EventAdminController;
use App\Http\Controllers\Admin\AdminForgotPasswordController;
use App\Http\Controllers\Admin\GalleryAdminController;


Route::get('/lang/{locale}', function ($locale) {

    if (in_array($locale, config('app.available_locales'))) {
        session(['locale' => $locale]);
    }

    return redirect()->back();

})->name('lang.switch');

Route::prefix('reckon-product')->group(function () {

    // Basic Pages
    Route::get('/', [ReckonProductController::class, 'home'])->name('reckon_product.home');
    Route::get('/about', [ReckonProductController::class, 'about'])->name('reckon_product.about');
    Route::get('/management', [ReckonProductController::class, 'management'])->name('reckon_product.management');

    /**
     * ========================
     *   PRODUCT ROUTES
     * ========================
     */

    // All product categories page
    Route::get('/products', 
        [ReckonProductController::class, 'products'])
        ->name('reckon_product.products');

    // Single Category + Sub-Products + Search
    Route::get('/products/{slug}', 
        [ReckonProductController::class, 'products'])
        ->name('reckon_product.category');


    /**
     * ========================
     *  OTHER STATIC PAGES
     * ========================
     */

    Route::get('/compliance', [ReckonProductController::class, 'compliance'])->name('reckon_product.compliance');
    Route::get('/human-resource', [ReckonProductController::class, 'humanResource'])->name('reckon_product.human_resource');
    Route::get('/csr-initiatives', [ReckonProductController::class, 'csrInitiatives'])->name('reckon_product.csr_initiatives');
    Route::get('/achievements', [ReckonProductController::class, 'achievements'])->name('reckon_product.achievements');
    Route::get('/voice-of-customer', [ReckonProductController::class, 'voiceOfCustomer'])->name('reckon_product.voice_of_customer');
    Route::get('/news-updates', [ReckonProductController::class, 'newsUpdates'])->name('reckon_product.news_updates');
    Route::get('/upcoming-events', [ReckonProductController::class, 'upcomingEvents'])->name('reckon_product.upcoming_events');
    Route::get('/newsletter', [ReckonProductController::class, 'newsletter'])->name('reckon_product.newsletter');

    /**
     * ========================
     *         BLOGS
     * ========================
     */

    Route::get('/blogs', [ReckonProductController::class, 'blogs'])->name('reckon_product.blogs');
    Route::get('/blogs/{id}', [ReckonProductController::class, 'blogDetail'])->name('reckon_product.blog_detail');

    /**
     * ========================
     *         CAREER
     * ========================
     */

    Route::get('/careers', [ReckonProductController::class, 'careers'])->name('reckon_product.careers');
    Route::post('/submit-career', [ReckonProductController::class, 'submitCareer'])->name('reckon_product.submit_career');

    /**
     * ========================
     *        CONTACT
     * ========================
     */

    Route::get('/contact', [ReckonProductController::class, 'contact'])->name('reckon_product.contact');
    Route::post('/contact', [ReckonProductController::class, 'submitContact'])->name('reckon_product.submit_contact');

    /**
     * ========================
     *        MEDIA CENTRE
     * ========================
     */

    Route::get('/media-centre', [ReckonProductController::class, 'mediaCentre'])->name('reckon_product.media_centre');
	Route::get('/gallery', [ReckonProductController::class, 'gallery'])
     ->name('reckon_product.gallery');
	 Route::post('/download-pdf', [ReckonProductController::class, 'downloadPdf'])
    ->name('reckon_product.download_pdf');



});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'doLogin'])->name('doLogin');
    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
	// ✅ Forgot Password (NO AUTH)
    Route::get('/forgot-password', [AdminForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('forgot.password');

    Route::post('/forgot-password', [AdminForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('forgot.password.email');

    Route::get('/reset-password/{token}', [AdminForgotPasswordController::class, 'showResetForm'])
        ->name('reset.password');

    Route::post('/reset-password', [AdminForgotPasswordController::class, 'resetPassword'])
        ->name('reset.password.update');

    // Protect the routes with middleware later
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Product Management
        Route::get('/products', [ProductAdminController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductAdminController::class, 'create'])->name('products.create');
        Route::post('/products/store', [ProductAdminController::class, 'store'])->name('products.store');
        Route::get('/products/edit/{id}', [ProductAdminController::class, 'edit'])->name('products.edit');
        Route::post('/products/update/{id}', [ProductAdminController::class, 'update'])->name('products.update');
        Route::delete('/products/delete/{id}', [ProductAdminController::class, 'destroy'])->name('products.destroy');
	
	     // Show Sub Product Create Page
        Route::get('/subproducts/create', [ProductAdminController::class, 'createSubProduct'])
            ->name('subproducts.create');
			
			Route::get('/products/{id}/sub-products', [ProductAdminController::class, 'listSubProducts'])
    ->name('products.subproducts');
	
	Route::get('/subproducts/edit/{id}', [ProductAdminController::class, 'editSubProduct'])
    ->name('subproducts.edit');

Route::post('/subproducts/update/{id}', [ProductAdminController::class, 'updateSubProduct'])
    ->name('subproducts.update');

Route::delete('/subproducts/delete/{id}', [ProductAdminController::class, 'deleteSubProduct'])
    ->name('subproducts.delete');



        // Store Sub Product
        Route::post('/subproducts/store', [ProductAdminController::class, 'storeSubProduct'])
            ->name('subproducts.store');
        // Management Team
        Route::get('/management', [ManagementAdminController::class, 'index'])->name('management.index');
        Route::get('/management/create', [ManagementAdminController::class, 'create'])->name('management.create');
        Route::post('/management/store', [ManagementAdminController::class, 'store'])->name('management.store');
		Route::get('/products/{slug}', [ProductController::class, 'showByCategory'])->name('reckon_product.products');
		Route::get('/management/edit/{id}', [ManagementAdminController::class, 'edit'])->name('management.edit');
		Route::post('/management/update/{id}', [ManagementAdminController::class, 'update'])->name('management.update');
		Route::delete('/management/delete/{id}', [ManagementAdminController::class, 'destroy'])->name('management.delete');
						// Blog Management
		Route::get('/blog', [BlogAdminController::class, 'index'])->name('blog.index');
		Route::get('/blog/create', [BlogAdminController::class, 'create'])->name('blog.create');
		Route::post('/blog/store', [BlogAdminController::class, 'store'])->name('blog.store');
		Route::get('/blog/edit/{id}', [BlogAdminController::class, 'edit'])->name('blog.edit');
		Route::post('/blog/update/{id}', [BlogAdminController::class, 'update'])->name('blog.update');
		Route::delete('/blog/delete/{id}', [BlogAdminController::class, 'destroy'])->name('blog.destroy');

		Route::post('/blog/toggle-status/{id}', [BlogAdminController::class, 'toggleStatus'])->name('blog.toggleStatus');

		// Career Openings
		Route::get('/careers', [CareerAdminController::class, 'index'])->name('career.index');
		Route::get('/careers/create', [CareerAdminController::class, 'create'])->name('career.create');
		Route::post('/careers/store', [CareerAdminController::class, 'store'])->name('career.store');
		Route::get('/careers/edit/{id}', [CareerAdminController::class, 'edit'])->name('career.edit');
		Route::post('/careers/update/{id}', [CareerAdminController::class, 'update'])->name('career.update');
		Route::delete('/careers/delete/{id}', [CareerAdminController::class, 'destroy'])->name('career.destroy');


		// Media Management
		Route::get('/media', [MediaAdminController::class, 'index'])->name('media.index');
		Route::get('/media/create', [MediaAdminController::class, 'create'])->name('media.create');
		Route::post('/media/store', [MediaAdminController::class, 'store'])->name('media.store');
		Route::get('/media/edit/{id}', [MediaAdminController::class, 'edit'])->name('media.edit');
		Route::post('/media/update/{id}', [MediaAdminController::class, 'update'])->name('media.update');
		Route::delete('/media/delete/{id}', [MediaAdminController::class, 'destroy'])->name('media.destroy');
		Route::post('/media/toggle-status/{id}', [MediaAdminController::class, 'toggleStatus'])->name('media.toggleStatus');
		Route::get('/products/{id}/sub-products', [ProductAdminController::class, 'listSubProducts'])
    ->name('products.subproducts');
	
	// Events Management
Route::get('/events', [EventAdminController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventAdminController::class, 'create'])->name('events.create');
Route::post('/events/store', [EventAdminController::class, 'store'])->name('events.store');
Route::get('/events/edit/{id}', [EventAdminController::class, 'edit'])->name('events.edit');
Route::post('/events/update/{id}', [EventAdminController::class, 'update'])->name('events.update');
Route::delete('/events/delete/{id}', [EventAdminController::class, 'destroy'])->name('events.delete');
Route::post('/events/toggle-status/{id}', [EventAdminController::class, 'toggleStatus'])->name('events.toggleStatus');

// Gallery Management
Route::get('/gallery', [GalleryAdminController::class, 'index'])->name('gallery.index');
Route::get('/gallery/create', [GalleryAdminController::class, 'create'])->name('gallery.create');
Route::post('/gallery/store', [GalleryAdminController::class, 'store'])->name('gallery.store');
Route::get('/gallery/edit/{id}', [GalleryAdminController::class, 'edit'])->name('gallery.edit');
Route::post('/gallery/update/{id}', [GalleryAdminController::class, 'update'])->name('gallery.update');
Route::delete('/gallery/delete/{id}', [GalleryAdminController::class, 'destroy'])->name('gallery.delete');
Route::post('/gallery/toggle-status/{id}', [GalleryAdminController::class, 'toggleStatus'])->name('gallery.toggleStatus');

		
	});
});