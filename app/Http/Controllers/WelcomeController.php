<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function hello() {
    	    return 'Hello World';
	}
    
    public function greeting() {
            return view('blog.hello')
                ->with('name', 'Andi')
                ->with('occupation', 'Astronaut');

    }

}

use Illuminate\Support\Facades\Route;

Route::get('/hello', [WelcomeController::class, 'hello']);

Route::get('/', [WelcomeController::class, 'Selamat Datang']);

Route::get('/about', [WelcomeController::class, 'Sharren, 244107020191']);

Route::get('/articles/{el}', [WelcomeController::class, 'Halaman Artikel dengan Id {el}']);

Route::get('/greeting', [WelcomeController::class, 'greeting']);