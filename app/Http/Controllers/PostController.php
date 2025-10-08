<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
   public function createPost(){
  
        $incomingFields = request()->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $incomingFields['title'] = strip_tags($incomingFields['title']);
        $incomingFields['body']  = strip_tags($incomingFields['body']);
        $incomingFields['user_id']= auth()->id();


        // Create the post (ensure App\Models\Post exists and has fillable for title and body)
        $post =  Post::create($incomingFields);

        // Return JSON response for API callers
        return redirect ('/');

   }

   public function showEditForm(Post $post){

    if (auth()->id() != $post->user_id) {
        return redirect('/')->with('error', 'You do not have permission to edit this post.');
    }
    return view('edit-post',['post'=>$post]);
}

   public function actualEdit(Post $post, Request $request){

     if (auth()->id() != $post->user_id) {
        return redirect('/')->with('error', 'You do not have permission to edit this post.');
    }

         $incomingFields = $request->validate([
              'title' => 'required',
              'body'  => 'required',
       ]);

       $incomingFields['title'] = strip_tags($incomingFields['title']);
       $incomingFields['body']  = strip_tags($incomingFields['body']);

       $post->update($incomingFields);

       return redirect('/');
   }

   public function deletePost(Post $post){
    if (auth()->id() != $post->user_id) {
        return redirect('/')->with('error', 'You do not have permission to delete this post.');
    }

    $post->delete();
    return redirect('/')->with('success', 'Post deleted successfully.');
   }
}
