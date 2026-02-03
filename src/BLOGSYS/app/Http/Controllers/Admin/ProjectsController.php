<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectsController extends FunctionController
{
    public function index()
    {
        $data = Project::with(['user'])->get();

//        dd($data);

        return view('admin.projects.index', compact('data'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('ProjectStoreRequest', [
            'user_id'=>['required'],
            'thumbnail'=>['required','image','mimes:jpg,png,jpeg,gif'],
            'tags'=>['required'],
            'uniq'=>['required'],
            'title'=>['required'],
            'description'=>['required'],
            'status'=>['required'],
            'github_url' => ['required'],
        ]);

        $request->uniq = $this->remove_special($request->uniq);

        if($this->uniqueProjectCheck($request->uniq) === true){

            $thumbnail = $this->upload_image($request->file('thumbnail'),'projects',$request->uniq);

            $project = Project::create([
                'user_id'=>$request->user_id,
                'thumbnail'=>$thumbnail,
                'uniq'=>$request->uniq,
                'title'=>$request->title,
                'description'=>$request->description,
                'tags'=> json_encode(explode(",", $request->tags)),
                'status' => $request->status,
                'github_url' => $request->github_url,
            ]);

            return redirect(route('admin.projects.index'))->with('status','project-created');
        }

        return back()->with('error','Whoops!');
    }

    public function edit($id): View
    {
        $project = Project::findOrFail($id);

        $tags = "";

        foreach(json_decode($project->tags) as $tag){ $tags .= $tag.','; }


        return view('admin.projects.edit',['project'=> $project,'tags'=> rtrim($tags, ',')]);
    }


    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('ProjectUpdateRequest', [
            'id'=>['required'],
            'user_id'=>['required'],
            'tags'=>['required'],
            'old_thumbnail'=>['required'],
            'thumbnail'=>['sometimes','image','mimes:jpg,png,jpeg,gif'],
            'uniq'=>['required'],
            'title'=>['required'],
            'description'=>['required'],
            'status'=>['required'],
            'github_url' => ['required']
        ]);


        $request->uniq = $this->remove_special($request->uniq);

        $thumbnail = $request->old_thumbnail;

        if($request->hasFile('thumbnail')){

            $thumbnail = $this->upload_image($request->file('thumbnail'),'projects',$request->uniq);
        }

        $project = Project::whereId($request->id)->update([
            'user_id'=>$request->user_id,
            'thumbnail'=>$thumbnail,
            'uniq'=>$request->uniq,
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status,
            'tags'=> json_encode(explode(",", $request->tags)),
            'github_url' => $request->github_url
        ]);

        return redirect(route('admin.projects.index'))->with('status','project-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $project = Project::findOrFail($request->project_id);

        if($project->delete()){
            return redirect(route('admin.projects.index'))->with('status','project-deleted');
        }
        return redirect(route('admin.projects.index'))->with('status','project-unsuccess-delete');

    }
}
