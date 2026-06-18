<?php

namespace App\Http\Controllers;
use App\Models\Brand;
use App\Models\Edition;
use App\Models\Product;
use App\Models\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request){
        $products = Product::get();
        $editions = Edition::get();
        $images = Image::get();
        return view('product.index')->with('message','')->with('products',$products)->with('images',$images)->with('editions',$editions);
    }

    public function view(Request $request){
        $product = Product::find($request->id);
        return view('product.view')->with('product',$product)->with('message','');
    }

    public function create(Request $request){
        $editions = Edition::get();
        return view('product.create')->with('editions',$editions)->with('message','');
    }

    public function insert(Request $request){
        try{
            $product = Product::create([
                'name_product' => $request->name_product,
                'rarity_product' => $request->rarity_product,
                'price_product' => $request->price_product,
                'production_date' => $request->production_date,
                'stock' => $request->stock ?? 0,
                'edition_id' => $request->edition_id
            ]);
            
            if ($request->hasFile('image_product')){
                foreach ($request->file('image_product') as $file){
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('assets/brands'),$filename);

                    \App\Models\Image::create([
                        'image_path' => 'assets/brands/'. $filename,
                        'product_id' => $product->id
                    ]);
                }
            }
            $message = "A new Product named ". $product->name_product . " has been created";
            return redirect()->route('products.index')->with('message',$message);
        }catch(\Throwable $e){
            $message = "An error occured : {{$e->getMessage()}}";
            return view('product.create')->with('message',$message);
        }
    }

    public function edit(Request $request){
        $product = Product::with('images')->find($request->id);
        $editions = Edition::get(); 
        return view('product.edit')->with('product',$product)->with('message','')->with('editions',$editions);
    }

    public function update(Request $request) {
        try {
            $id = $request->id;
            $product = Product::find($id);

            if (!$product) {
                return redirect()->back()->with('message', 'Product not found!');
            }

            $product->update([
                'name_product'    => $request->name_product,
                'rarity_product'  => $request->rarity_product,
                'price_product'   => $request->price_product,
                'production_date' => $request->production_date,
                'stock'           => $request->stock ?? 0,
                'edition_id'      => $request->edition_id,
            ]);

            if ($request->has('delete_images')) {
                foreach ($request->delete_images as $imageId) {
                    if ($imageId) { 
                        $img = \App\Models\Image::find($imageId);
                        if ($img) {
                            $filePath = public_path($img->image_path);
                            if (File::exists($filePath)) {
                                File::delete($filePath);
                            }
                            $img->delete();
                        }
                    }
                }
            }

            if ($request->hasFile('image_product')) {
                foreach ($request->file('image_product') as $file) {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/products'), $filename);

                    \App\Models\Image::create([
                        'product_id' => $product->id,
                        'image_path' => 'uploads/products/' . $filename
                    ]);
                }
            }

            return redirect()->route('products.index')->with('message', 'Product updated successfully!');

        } catch (\Throwable $e) {
            return redirect()->back()->with('message', 'Error: ' . $e->getMessage());
        }
    }


    public function delete(Request $request) {
        $product = Product::with('images')->find($request->id);

        if ($product) {
            foreach ($product->images as $image) {
                $filePath = public_path($image->image_path);

                if (File::exists($filePath)) {
                    File::delete($filePath);
                }

                $image->delete();
            }

            $product->delete();

            return redirect()->back()->with('message', 'Product and its images deleted successfully!');
        }

        return redirect()->back()->with('message', 'Product not found!');
    }


}
