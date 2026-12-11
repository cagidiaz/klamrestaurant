<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{MenuController, ContactController, BulletinController};

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\Sitemap\SitemapGenerator;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/generate-sitemap', function () {
    SitemapGenerator::create(config('app.url'))
        //->writeToFile('/usr/home/marisol-films/web/sitemap.xml');
        ->writeToFile('/users/jordiverdaguer/Code/klam/public/sitemap.xml');
});
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    Route::post('/send-form', [ContactController::class, 'send']);
    Route::get('/', function () {
        return view('welcome');
    });
    Route::get('/'.__('general.route-about'), function () {
        return view('about');
    });
   
    Route::get('/'.__('general.route-contact'), function () {
        return view('contact');
    });
    Route::get('/'.__('general.route-cookies'), function () {
        return view('politica-cookies');
    });
    Route::get('/'.__('general.route-privacy'), function () {
        return view('politica-privacitat');
    });
    Route::get('/'.__('general.route-menus'),[MenuController::class, 'index']);
    Route::get('/'.__('general.route-news'),[BulletinController::class, 'index']);
    Route::get('/'.__('general.route-new').'/{slug}',[BulletinController::class, 'detail']);

    
});
