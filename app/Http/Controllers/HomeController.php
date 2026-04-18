<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
class HomeController extends Controller
{



    public function upload(Request $request)
        {
            $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $file = $request->file('image');

            $filename = time() . '.' . $file->getClientOriginalExtension();

            $path = public_path('uploads/' . $filename);

            // Resize image
             Image::read($file)
            ->resize(300, 300)
            ->save($path);

            return back()->with('success', 'Image uploaded successfully!');
         }


    public function index(){
        return view('frontend.index');
    }

    public function about(){
        return view('frontend.about');
    }

     public function products(){
        return view('frontend.products');
    }

    public function premiumSonaMasoori(){
        return view('frontend.premium-sona-masoori');
    }

    public function bptRice(){
        return view('frontend.bpt-rice');
    }

    public function hmtRice(){
        return view('frontend.hmt-rice');
    }

    public function jsrRice(){
        return view('frontend.jsr-rice');
    }



    public function certification(){
        return view('frontend.certification');
    }

      public function packaging(){
        return view('frontend.packaging');
    }

     public function contact(){
        return view('frontend.contact');
    }

        public function term(){
            return view('frontend.term');
        }
}
