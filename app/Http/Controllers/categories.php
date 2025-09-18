<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class categories extends Controller
{
    Schema::create('categories', Function (Blueprint $table)) {
        $table->id();
        $table->string('category_name');
        $table->text('description')->nullable(); 
        $table->timestamp();

       
    }
}
