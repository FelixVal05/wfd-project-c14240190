<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Edition;
use Illuminate\Http\Request;

class EditionController extends Controller
{
    public function index(Request $request)
    {
        $editions = Edition::get();
        $brands = Brand::get();

        return view('edition.index')->with('editions', $editions)->with('message', '')->with('brands', $brands);
    }

    public function view(Request $request)
    {
        $edition = Edition::find($request->id);

        return view('edition.view')->with('edition', $edition)->with('message', '');
    }

    public function create(Request $request)
    {
        $brands = Brand::get();

        return view('edition.create')->with('brands', $brands)->with('message', '');
    }

    public function insert(Request $request)
    {
        try {
            $edition = Edition::create([
                'name_edition' => $request->name_edition,
                'size' => $request->size,
                'description_edition' => $request->description_edition,
                'brand_id' => $request->brand_id,
            ]);
            $message = 'A new Edition called '.$edition->name_edition.' has been added';

            return redirect()->route('editions.index')->with('message', $message);
        } catch (\Throwable $e) {
            $message = "An error occured : {{$e->getMessage()}}";

            return view('edition.create')->with('message', $message);
        }
    }

    public function edit(Request $request)
    {
        $brands = Brand::get();
        $edition = Edition::find($request->id);

        return view('edition.edit')->with('brands', $brands)->with('edition', $edition)->with('message', '');
    }

    public function update(Request $request)
    {
        $id = $request->id;
        try {
            $edition = Edition::find($id);
            $edition->name_edition = $request->name_edition;
            $edition->size = $request->size;
            $edition->description_edition = $request->description_edition;
            $edition->brand_id = $request->brand_id;
            $edition->save();
            $message = 'Data of Edition '.$request->name_edition.' has been changed';

            return redirect()->route('editions.index')->with('message', $message);
        } catch (\Throwable $e) {
            $message = "An error occured : {{$e->getMessage()}}";
            $edition = Edition::find($id);
            $brands = Brand::get();

            return view('edition.edit')->with('message', $message)->with('edition', $edition)->with('brands', $brands);
        }
    }

    public function delete(Request $request)
    {
        $edition = Edition::find($request->id);
        if ($edition) {
            $edition->delete();
            $message = 'Edition '.$edition->name_edition.' has been deleted';
        } else {
            $message = 'Edition not found!';
        }

        return redirect()->route('editions.index')->with('message',$message);
    }
}
