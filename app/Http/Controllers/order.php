<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class order extends Controller
{
    Schema::create('order', Function (Blueprint $table)) {
        $table->id();
        $table->string('order_date');
        $table->text('quantity')->nullable(); 
        
        $table->foreignId('product_id')->constraint()->onDelete('Cascade');
        $table->timestamp();
    }
}
