<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Mail\PostCreateMail;
use Illuminate\Http\Request;
use App\Models\Post;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use function Symfony\Component\Clock\now;

class PostController extends Controller
{

    public function index() {
        $posts = Post::orderBy('id', 'DESC')->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create() {
        return view('posts.create');
    }

    public function show(Post $post) {
        return view('posts.show', compact('post'));
    }

    public function store(StorePostRequest $request) {
        
        // $request->validate([
        //     'title' => 'required|min:5|max:255',
        //     'slug' => 'required|unique:posts',
        //     'content' => 'required',
        //     'category' => 'required',
        // ]);

        try {
            DB::beginTransaction();

            $postId = DB::table('posts')->insertGetId([
                'title' => $request->title,
                'slug' => $request->slug,
                'content' => $request->content,
                'category' => $request->category,
                'created_at' => now(),
                'updated_at' =>now()
            ]);

            DB::commit();

            return redirect()->route('posts.index')->with('success', 'Post creado correctamente');

        } catch (\Exception $e) {
            
            DB::rollBack();
            return redirect()->back()->with('error', 'Hubo un error al crear el post');
        }
        
        // try {
        //     DB::beginTransaction();
    
        //     $postId = DB::table('posts')->insertGetId([
        //         'title' => $request->title,
        //         'slug' => $request->slug,
        //         'content' => $request->content,
        //         'category' => $request->category,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
    
        //     $post = DB::table('posts')->where('id', $postId)->first();
    
        //     // Mail::to('prueba@prueba.com')->send(new PostCreateMail($post));
    
        //     DB::commit();
    
        //     return redirect()->route('posts.index')
        //         ->with('success', 'Post creado correctamente');
    
        // } catch (\Exception $e) {
    
        //     DB::rollBack();
    
        //     return redirect()->back()
        //         ->with('error', 'Error al crear el post');
        // }
    }


    public function edit(Post $post) {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post) {

        $request->validate([
            'title' => 'required|min:5|max:255',
            'slug' => "required|unique:posts,slug,{$post->id}",
            'content' => 'required',
            'category' => 'required',
        ]);

        $post->title = $request->title;
        $post->slug = $request->slug;
        $post->content = $request->content;
        $post->category = $request->category;

        $post->save();

        return redirect()->route('posts.show', $post);
    }

    public function destroy(Post $post) {
        $post->delete();

        return redirect()->route('posts.index');
    }

}

