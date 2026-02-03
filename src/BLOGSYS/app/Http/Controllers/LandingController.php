<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\BlogViewLog;

class LandingController extends Controller
{

    public function index()
    {
        $blogs = BlogPost::release()->take(6)->get();
        $projects = Project::take(6)->get();
        $tag = $this->get_all_tag();

        return view('index',['posts'=>$blogs,'tags'=>$tag, 'projects' => $projects]);
    }
    public function detail($uniq)
    {
        $blog = BlogPost::release()->where('uniq',$uniq)->first();

        $newest = BlogPost::release()->paginate(4);

        if(isset($blog->title)){
            $this->blog_log($blog->id,request()->ip());
            return view('blog-detail',['post'=>$blog,'relatedPosts'=>$newest]);
        }
        return abort(404);
    }
    public function tag()
    {
        $tag = $this->get_all_tag();
        return view('blog-tag',['tags'=>$tag]);
    }

    public function tag_detail($tag)
    {
        $blogs = $this->get_blog_with_tag($tag);

        $tag =  Tag::where('slug', $tag)->first();

        return view('blog-tag-detail',['blogs'=> $blogs, 'tag'=> $tag]);
    }

    public function get_all_tag()
    {
        $tag = BlogPost::select('tag')->get();
        $new_tag = [];
        foreach($tag as $tg){
            foreach(json_decode($tg->tag) as $t){
                array_push($new_tag,$t);
            }
        }
        return array_count_values($new_tag);
    }

    public function get_blog_with_tag($tag)
    {
        return BlogPost::release()->latest()->whereHas('tags', function ($query) use($tag) {
            $query->where('slug', $tag);
        })->with(['author'])->take(10)->get();

    }
    public function sitemap()
    {
        $route = [
            ['index','1.00'],
        ];
        $blog_list = BlogPost::release()->get();
        $tag = $this->get_all_tag();
        // dd($route);
        return response()->view('sitemap',['route'=>$route,'blog_list'=>$blog_list,'tag_list'=>$tag])->header('Content-Type', 'text/xml');
    }

    public function blog_log($blog_id,$ip_address) {
        $log = new BlogViewLog;
        $log->blog_post_id = $blog_id;
        $log->ip_address = $ip_address;
        $log->save();
    }

    public function projects()
    {
        $projects = Project::take(10)->get();

         return view('projects', compact('projects'));
    }
}
