<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiscussionController extends Controller
{
    public function index(ClassModel $class)
    {
        $discussions = $class->discussions()
                           ->with(['user', 'replies.user'])
                           ->latest()
                           ->paginate(10);

        return view('discussions.index', compact('class', 'discussions'));
    }

    public function create(ClassModel $class)
    {
        return view('discussions.create', compact('class'));
    }

    public function store(Request $request, ClassModel $class)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $class->discussions()->create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect()->route('classes.discussions.index', $class)
            ->with('success', 'Diskusi berhasil dibuat!');
    }

    public function show(ClassModel $class, Discussion $discussion)
    {
        $discussion->load(['user', 'replies.user']);
        return view('discussions.show', compact('class', 'discussion'));
    }

    public function reply(Request $request, ClassModel $class, Discussion $discussion)
    {
        $request->validate([
            'content' => 'required|string'
        ]);

        $discussion->replies()->create([
            'user_id' => Auth::id(),
            'content' => $request->content
        ]);

        return back()->with('success', 'Balasan berhasil dikirim!');
    }

    public function destroy(ClassModel $class, Discussion $discussion)
    {
        if ($discussion->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $discussion->delete();
        return redirect()->route('classes.discussions.index', $class)
            ->with('success', 'Diskusi berhasil dihapus!');
    }

    public function destroyReply(ClassModel $class, Discussion $discussion, DiscussionReply $reply)
    {
        if ($reply->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $reply->delete();
        return back()->with('success', 'Balasan berhasil dihapus!');
    }
}