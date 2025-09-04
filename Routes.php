<?php 
    return [  

        App\Core\Route::get('|^genre/([0-9]+)/?$|', 'Genre', 'show'),

        App\Core\Route::get('|^book/([0-9]+)/?$|', 'Book', 'show'),
        App\Core\Route::any('|^.*$|', 'Main', 'home')
        
    ];


