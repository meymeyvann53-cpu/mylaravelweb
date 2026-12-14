<?php

use App\Http\Controllers\Studentcontroller;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Console\Descriptor\ReStructuredTextDescriptor;
route::get('/', function(){
    return view('home');
})->name('home');
route::get('/about', function(){
    return view('about');
})->name('about');
route::get('/contact',function(){
    return view('contact');
})->name('contact');
route::get('/skills',function(){
    return view('skills');
})->name('skills');
route::get('/projects',function(){
    return view('projects');
})->name('projects');
route::get('/experience',function(){
    return view('experience');
})->name('experience');
route::get('/education',function(){
    return view('education');
})->name('education');
Route::get('/language/{locale}', function ($locale) {

    if (!in_array($locale, ['en', 'kh'])) {
        abort(404);
    }

    session(['locale' => $locale]);

    return redirect()->back();

})->name('language.switch');