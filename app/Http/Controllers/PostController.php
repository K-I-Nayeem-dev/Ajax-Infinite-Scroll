<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index(Request $request)
    {
        $posts = Post::latest()->paginate(10);
        if ($request->ajax()) {
            $view = view('posts.load', compact('posts'))->render();
            return Response::json(['view' => $view, 'nextPageUrl' => $posts->nextPageUrl()]);
        }
        return view('posts.index', compact('posts'));
    }
}
