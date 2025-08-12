<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/augusto", function (){

    $ninjas = [["name" => "Augusto", "age" => 30, "city" => "New York" , "id" => 1],
              ["name" => "luis", "age" => 20, "city" => "New York" , "id" => 2]
];
    
    $greetings = "hello";
    return view("augusto.index", ["greetings" => $greetings ,"ninjas" => $ninjas]);
});


Route::get("/augusto/create", function (){
    
    return view("augusto.create");
});

Route::get("/augusto/{id}", function ($id){
    
    return view("augusto.show", ["id" => $id]);
});