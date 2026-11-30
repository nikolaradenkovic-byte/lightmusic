<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Song;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Song $song)
    {
        $request->validate([
            'comment' => ['required', 'string', 'max:255'],
            'attachment' => ['nullable', 'image', 'mimes:webp', 'max:1024'],
        ]);

        $data = [
            'comment' => $request->comment,
            'user_id' => Auth::id(),
        ];

        $attachment = request()->file('attachment');

        if ($attachment instanceof UploadedFile) {
            $data['attachment'] = DB::raw('0x'.bin2hex(file_get_contents($attachment->getRealPath())));
            $data['attachment_mime_type'] = $attachment->getMimeType();
        }

        $song->comments()->create($data);

        return back()->with('success', 'Comment has been added.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('update', Auth::user());

        $comment->delete();

        return back()->with('success', 'Comment has been deleted.');
    }

    public function attachment(Comment $comment)
    {
        return response($comment->attachment)
            ->header('Content-Type', $comment->attachment_mime_type)
            ->header('Content-Disposition', 'inline');
    }
}
