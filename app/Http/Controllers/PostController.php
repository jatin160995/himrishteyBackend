<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index');
    }
    
    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = Post::latest()->select('*');
    
            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $editUrl = route('edit-blog', $row->id);
                    $deleteUrl = route('delete-blog', $row->id);
    
                    return '
                        <a href="'.$editUrl.'" class="btn btn-sm btn-primary">Edit</a>
                        <form action="'.$deleteUrl.'" method="POST" style="display:inline-block;">
                            '.csrf_field().'
                            '.method_field("delete").'
                            <button type="submit"  onclick="return confirm("Are you sure you want to delete this post?");" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    ';
                })
               ->addColumn('image', function($row) {
                    if(!empty($row->featured_image)){
                        $img = '<img src="'.$row->featured_image.'" width="60">';
                    } else {
                        $img = '<img src="'.asset('images/default.png').'" width="60">';
                    }
                    return $img;
                })
                ->rawColumns(['action','image'])
                ->make(true);
        }
    }


    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $slug = Str::slug($request->title);

        if (Post::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $imagePath = null;
        if($request->has('featured_image')){
            $image = $request->file('featured_image');
            $path = public_path(). '/posts/';
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $filename);
            $imagePath= url('/').'/public/posts/'.$filename;
        }

        Post::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'featured_image' => $imagePath,
            'is_published' => $request->is_published ?? 0,
            'published_at' => $request->is_published ? now() : null,
        ]);

        return redirect()->route('blogs')
            ->with('success', 'Post created successfully');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request)
    {
        $post = Post::find($request->id);
        $imagePath = null;
        if($request->has('featured_image')){
            $image = $request->file('featured_image');
            $path = public_path(). '/posts/';
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $filename);
            $imagePath= url('/').'/public/posts/'.$filename;
        }else{
            $imagePath = $post->featured_image;
        }

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'meta_title' => $request->meta_title,
            'featured_image' => $imagePath,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()->route('blogs')
            ->with('success', 'Post updated successfully');
    }

    public function destroy(Post $post)
    {
        // dd($post);
        $post->delete();

        return redirect()->route('blogs')
            ->with('success', 'Post deleted successfully');
    }
}