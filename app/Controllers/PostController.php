<?php

namespace App\Controllers;
use App\Models\PostModel;

class PostController extends BaseController
{
    public function index()
    {
        $post = new PostModel();
        $data['posts'] = $post->findAll();

        return view('posts/index', $data);
    }

    public function detail($id)
{
    $post = new \App\Models\PostModel();
    $data['post'] = $post->find($id);

    return view('posts/detail', $data);
}
}