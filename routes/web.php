<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Dashboard\AboutController;
use App\Http\Controllers\Dashboard\WhyUsController;
use App\Http\Controllers\Dashboard\GalleryController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\CounterController;
use App\Http\Controllers\Dashboard\CompanyAboutController;
use App\Http\Controllers\Dashboard\PagserviceController;
use App\Http\Controllers\Dashboard\ContactController;
use App\Http\Controllers\Dashboard\ContactSettingsController;
use App\Http\Controllers\Dashboard\BranchesController;
use App\Http\Controllers\Dashboard\MessagesController;
use App\Http\Controllers\Dashboard\TestimonialController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\PagContactController;
use App\Http\Controllers\Dashboard\ProjectController as AdminProjectController;
use App\Http\Controllers\Frontend\ProjectController as FrontProjectController;
use App\Http\Middleware\SetLocale;
use App\Http\Controllers\SeoSettingController;

Route::get('/lang/{lang}', function ($lang) {
    session(['locale' => $lang]);
    return redirect()->back();
})->name('switch.language');

Auth::routes(['register' => false]);

Route::middleware([SetLocale::class])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('frontend.home');

    Route::get('/about-us', function () {
        $about = \App\Models\CompanyAbout::first();
        $whyus = \App\Models\WhyUs::first();
        $story = \App\Models\About::first();
        $counter = \App\Models\Counter::first();
        return view('frontend.about-us', compact('about', 'whyus', 'story', 'counter'));
    })->name('frontend.about-us');

    Route::get('/services', function () {
        $pagservices = \App\Models\Pagservice::orderBy('sort_order')->with('images')->get();
        return view('frontend.our_services', compact('pagservices'));
    })->name('frontend.services');

    Route::get('/services/{slug}', [App\Http\Controllers\Frontend\ServiceController::class, 'show'])->name('services.show');

    Route::get('/projects', function () {
        $projects = App\Models\Project::with('images')->latest()->get();
        return view('frontend.guests-reviews', compact('projects'));
    })->name('projects.items');

    Route::get('/projects/{slug}', [FrontProjectController::class, 'show'])->name('testimonials');

    Route::get('/contact', [PagContactController::class, 'index'])->name('pag.contact');
    Route::post('/contact-send', [PagContactController::class, 'send'])
        ->middleware('throttle:8,1')
        ->name('contact.send');

    // Legacy redirects
    Route::redirect('/pag_service', '/services');
    Route::redirect('/pag_services', '/services');
    Route::redirect('/projects_items', '/projects');
    Route::redirect('/contact/pag', '/contact');
    Route::redirect('/guests-reviews', '/projects');
});

Route::middleware(['auth', 'web'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('seo/{page}', [SeoSettingController::class, 'edit'])->name('seo.edit');
    Route::post('seo/{page}', [SeoSettingController::class, 'update'])->name('seo.update');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/index', [App\Http\Controllers\Dashboard\HomeController::class, 'index'])->name('home');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('section/edit', [App\Http\Controllers\Dashboard\SectionController::class, 'edit'])->name('sections.edit');
    Route::put('section/update', [App\Http\Controllers\Dashboard\SectionController::class, 'update'])->name('sections.update');
    Route::get('section/media/{id}/delete', [App\Http\Controllers\Dashboard\SectionController::class, 'deleteMedia'])->name('sections.media.delete');

    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::put('/about/update', [AboutController::class, 'update'])->name('about.update');

    Route::get('/whyus', [WhyUsController::class, 'index'])->name('whyus.index');
    Route::put('/whyus/update', [WhyUsController::class, 'update'])->name('whyus.update');

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::put('/gallery/update', [GalleryController::class, 'update'])->name('gallery.update');
    Route::post('/gallery/store', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/delete/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::put('gallery/{id}/edit', [GalleryController::class, 'editItem'])->name('gallery.editItem');

    Route::resource('faqs', App\Http\Controllers\Dashboard\FaqController::class)->except(['create', 'show', 'edit']);
    Route::resource('partners', App\Http\Controllers\Dashboard\PartnerController::class)->except(['create', 'show', 'edit']);

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::put('/services/update', [ServiceController::class, 'update'])->name('services.update');

    Route::get('/counters', [CounterController::class, 'index'])->name('counters.index');
    Route::put('/counters/update', [CounterController::class, 'update'])->name('counters.update');

    Route::get('/company-about', [CompanyAboutController::class, 'index'])->name('company_about.index');
    Route::put('/company-about/update', [CompanyAboutController::class, 'update'])->name('company_about.update');

    Route::resource('Pag_services', PagserviceController::class)
        ->names('Pag_services')
        ->parameters(['Pag_services' => 'pagservice']);

    Route::delete('Pag_services/image/{id}', [PagserviceController::class, 'deleteImage'])->name('Pag_services.deleteImage');

    Route::get('contact/settings', [ContactSettingsController::class, 'edit'])->name('contact.settings');
    Route::put('contact/settings', [ContactSettingsController::class, 'update'])->name('contact.settings.update');

    Route::resource('branches', BranchesController::class);

    Route::get('messages', [MessagesController::class, 'inbox'])->name('messages');
    Route::get('messages/{message}', [MessagesController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [MessagesController::class, 'destroy'])->name('messages.delete');

    Route::resource('testimonials', TestimonialController::class);

    Route::post('Pag_services/{id}/features', [PagserviceController::class, 'storeFeature'])->name('Pag_services.features.store');
    Route::delete('Pag_services/features/{id}', [PagserviceController::class, 'deleteFeature'])->name('Pag_services.features.delete');
    Route::put('Pag_services/features/{id}', [PagserviceController::class, 'updateFeature'])->name('Pag_services.features.update');

    Route::resource('projects', AdminProjectController::class);
    Route::post('projects/{project}/images', [AdminProjectController::class, 'storeImages'])->name('projects.images.store');
    Route::delete('projects/{project}/images/{image}', [AdminProjectController::class, 'destroyImage'])->name('projects.images.destroy');
    Route::post('projects/{project}/features', [AdminProjectController::class, 'storeFeature'])->name('projects.features.store');
    Route::delete('projects/{project}/features/{feature}', [AdminProjectController::class, 'destroyFeature'])->name('projects.features.destroy');
    Route::put('projects/features/{feature}', [AdminProjectController::class, 'updateFeature'])->name('projects.features.update');
});
