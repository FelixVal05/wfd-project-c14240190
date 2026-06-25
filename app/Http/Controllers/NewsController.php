<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = News::get();

        return view('admin.news.index')->with('message', '')->with('news', $news);
    }

    public function view(Request $request)
    {
        $news = News::find($request->id);

        return view('admin.news.view')->with('message', '')->with('news', $news);
    }

    public function create(Request $request)
    {
        return view('admin.news.create')->with('message', '');
    }

    public function insert(Request $request)
    {
        try {
            $path = null;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('assets/brands/'), $filename);
                $path = 'assets/brands/'.$filename;
            }
            $news = News::create([
                'thumbnail' => $path,
                'title' => $request->title,
                'content' => $request->content,
                'link' => $request->link,
            ]);
            $message = 'A new news has been added';

            return redirect()->route('news.index')->with('message', $message);
        } catch (\Throwable $e) {
            $message = "An error occured : {{$e->getMessage()}}";

            return view('admin.news.create')->with('message', $message);
        }
    }

    public function edit(Request $request)
    {
        $news = News::find($request->id);

        return view('admin.news.edit')->with('news', $news)->with('message', '');
    }

    public function update(Request $request)
    {
        $id = $request->id;
        try {
            $news = News::find($id);
            $news->title = $request->title;
            $news->content = $request->content;
            $news->link = $request->link;

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('assets/brands/'), $filename);
                $news->thumbnail = 'assets/brands/'.$filename;
            }

            $news->save();
            $message = 'Data of news ('.$request->title.') has been changed';

            return redirect()->route('news.index')->with('message', $message);
        } catch (\Throwable $e) {
            $message = "An error occured : {{$e->getMessage()}}";
            $news = News::find($id);

            return view('admin.news.edit')->with('message', $message)->with('news', $news);
        }
    }

    public function delete(Request $request)
    {
        $news = News::find($request->id);
        if ($news) {
            $imagePath = public_path($news->thumbnail);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
            $news->delete();
            $message = 'A News has been deleted';
        } else {
            $message = 'News not found';
        }

        return redirect()->route('news.index')->with('message',$message);
    }
}
