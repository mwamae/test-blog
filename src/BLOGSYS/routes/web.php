<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\SubscriptionController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

 Route::get('/test', function () {
     return view('test');
 });


Route::get('/about', function () {
    return view('about');
});



Route::get('/blog-category', function () {

    $categories = \App\Models\Tag::get();

    return view('blog-list', ['categories' => $categories]);
})->name('blog.category');



Auth::routes([
    'register' => false, // Registration Routes...
    'reset' => false, // Password Reset Routes...
    'verify' => false, // Email Verification Routes...
  ]);

Route::get('/sitemap.xml',[LandingController::class, 'sitemap'])->name('sitemap');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('auth')
        ->group(function(){
            Route::controller(App\Http\Controllers\Admin\BlogController::class)
                ->prefix('blog')
                ->name('blog.')
                ->group(function(){
                    Route::get('/','index')->name('index');
                    Route::get('/create','create')->name('create');
                    Route::get('/update/{id}','edit')->name('edit');

                    Route::post('/','store')->name('store');
                    Route::post('/media-upload','image_content_upload')->name('image_content_upload');
                    Route::put('/','update')->name('update');
                    Route::delete('/','destroy')->name('destroy');
            });

            Route::controller(App\Http\Controllers\Admin\ProjectsController::class)
                ->prefix('projects')
                ->name('projects.')
                ->group(function(){
                    Route::get('/','index')->name('index');
                    Route::get('/create','create')->name('create');
                    Route::get('/update/{id}','edit')->name('edit');

                    Route::post('/','store')->name('store');
                    Route::post('/media-upload','image_content_upload')->name('image_content_upload');
                    Route::put('/','update')->name('update');
                    Route::delete('/','destroy')->name('destroy');
                });
    });

require __DIR__.'/auth.php';


Route::get('/projects', [LandingController::class, 'projects']);

Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);

Route::get('/', [LandingController::class, 'index'])->name('index');
Route::get('/tag',[LandingController::class,'tag'])->name('tag');
Route::get('/category/{tag}',[LandingController::class,'tag_detail'])->name('tag.detail');

Route::get('/blog', function (\Illuminate\Http\Request $request) {

    $posts = \App\Models\BlogPost::release()->with(['author', 'tags'])->paginate(4);

    if ($request->wantsJson()) {
        return response()->json($posts);
    }

    $categories = \App\Models\Tag::get();

    return view('blog-list', compact('posts', 'categories'));

})->name('blog.index');

Route::get('/articles/{uniq}', [LandingController::class, 'detail'])->name('blog.detail');

