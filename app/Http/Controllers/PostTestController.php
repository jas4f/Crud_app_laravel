<?php

namespace App\Http\Controllers;

use App\Models\PostTest;
use Illuminate\Http\Request;

class PostTestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = PostTest::all();
        return view('post_tests.index',compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post_tests.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'content'=>'required'
        ]);
        PostTest::create($request->all());
        return redirect()->route('post_tests.index')->with('success', 'Post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(PostTest $postTest)
    {
        return view('post_tests.show', compact('postTest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PostTest $postTest)
    {
        return view('post_tests.edit', compact('postTest'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PostTest $postTest)
    {
        $request->validate([
            'title'=>'required',
            'content'=>'required'
        ]);
        $postTest->update($request->all());
        return redirect()->route('post_tests.index')->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PostTest $postTest)
    {
        $postTest->delete();
        return redirect()->route('post_tests.index')->with('success', 'Post deleted successfully.');
    }
}
