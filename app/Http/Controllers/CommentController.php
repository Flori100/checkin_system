<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, $taskId)
    {
        $attributes = $request->validated();
        $attributes['task_id'] = $taskId;
        $attributes['user_id'] = Auth::user()->id;

        if($request->hasFile('attachment')){
            $file = $request->file('attachment');

            $path = $file->store('comments', 'public');
            $attributes['attachment_path'] = $path;
            $attributes['attachment_name'] = $file->getClientOriginalName();
        }

        Comment::create($attributes);

        return redirect()->route('tasks.show', $taskId)->with('success', 'Comment added successfully!');
    }
}
