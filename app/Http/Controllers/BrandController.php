<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Edition;
use App\Models\Product;

class BrandController extends Controller
{
    public function index(Request $request){
        $brands = Brand::get();
        return view('brand.index')->with('brands',$brands)->with('message','');
    }

    public function view(Request $request){
        $brand = Brand::find($request->id);
        return view('brand.view')->with('brand',$brand)->with('message','');
    }

    public function create(Request $request){
        return view('brand.create')->with('message','');
    }

    public function insert(Request $request){
        try{
            $path = null;
            if ($request->hasFile('logo_brand')){
                $file = $request->file('logo_brand');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('assets/brands'),$filename);
                $path = 'assets/brands/' . $filename;
            }
            $brand = Brand::create([
                'logo_brand' => $path,
                'name_brand' => $request->name_brand,
                'year_production' => $request->year_production,
                'origin_country' => $request->origin_country,
                'description_brand' => $request->description_brand,
                'website_brand' => $request->website_brand
            ]);
            $message = "A new Brand called ". $brand->name_brand . " has been added";
            return redirect()->route('brands.index')->with('message',$message);
        }catch(\Throwable $e){
            $message = "An error occured : {{$e->getMessage()}}";
            return view('brand.create')->with('message',$message);
        }
    }

    public function edit(Request $request){
        $brand = Brand::find($request->id);
        return view('brand.edit')->with('brand',$brand)->with('message','');
    }

    public function update(Request $request){
        $id = $request->id;
        try{
            $brand = Brand::find($id);
            $brand->name_brand = $request->name_brand;
            $brand->year_production = $request->year_production;
            $brand->origin_country = $request->origin_country;
            $brand->description_brand = $request->description_brand;
            $brand->website_brand = $request->website_brand;
            
            if ($request->hasFile('logo_brand')){
                $file = $request->file('logo_brand');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('assets/brands'), $filename);
                $brand->logo_brand = 'assets/brands/' . $filename;
            }

            $brand->save();
            $message = "Data of Brand " . $request->name_brand . " has been changed";
            return redirect()->route('brands.index')->with('message',$message);
        }catch(\Throwable $e){
            $message = "An error occured : {{$e->getMessage()}}";
            $brand = Brand::find($id);
            return view('brand.edit')->with('message',$message)->with('brand',$brand);
        }
    }

    public function delete(Request $request){
        $brand = Brand::find($request->id);
        if ($brand){
            $imagePath = public_path($brand->logo_brand);
            if (File::exists($imagePath)){
                File::delete($imagePath);
            }
            $brand->delete();
            $message = "Brand " . $brand->name_brand ." has been deleted";
        }
        else {
            $message = "Brand not found!";
        }
        return redirect()->route('brands.index')->with('message',$message);
    }

    
}
