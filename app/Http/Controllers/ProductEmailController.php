<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewProductEmail;

class ProductEmailController extends Controller
{
    public function send(Product $product)
    {
        $emails = [
            'elyngumanid12@gmail.com',
            
        ];

        foreach ($emails as $email) {
            Mail::to($email)->send(new NewProductEmail($product));
        }

        return back()->with('success', 'Product emails sent successfully!');
    }
}
