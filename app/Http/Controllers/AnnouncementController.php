<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $user = auth()->user(); // current logged-in user

        $announcements = Announcement::latest()
            ->where(function ($query) use ($user) {
                $query->where('target_role', 'all') // visible sa lahat
                      ->orWhere('target_role', $user->role); // visible sa role nila
            })
            ->paginate(10);

        if ($user->role === 'super_admin') {
            return view('super_admin.announcement', compact('announcements'));
        }

        if ($user->role === 'admin') {
            return view('admin.announcement', compact('announcements'));
        }
       
    } 

    public function create()
    {
        return view('announcement.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'target_role' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:5120',
        ]);

        $imagePath = null;
        $attachmentPath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcements/images', 'public');
        }

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('announcements/files', 'public');
        }

        Announcement::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'content'     => $request->content,
            'target_role' => $request->target_role,
            'image'       => $imagePath,
            'attachment'  => $attachmentPath,
        ]);

        return redirect()->route('super_admin.announcement')
                 ->with('success', 'Announcement created successfully.');
    }

    public function show(Announcement $announcement)
    {
        return view('announcement.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        return view('announcement.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'target_role' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:5120',
        ]);

        $data = $request->only('title', 'content', 'target_role');

        if ($request->hasFile('image')) {
            // delete old image kung meron
            if ($announcement->image && Storage::disk('public')->exists($announcement->image)) {
                Storage::disk('public')->delete($announcement->image);
            }
            $data['image'] = $request->file('image')->store('announcements/images', 'public');
        }

        if ($request->hasFile('attachment')) {
            // delete old attachment kung meron
            if ($announcement->attachment && Storage::disk('public')->exists($announcement->attachment)) {
                Storage::disk('public')->delete($announcement->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('announcements/files', 'public');
        }

        $announcement->update($data);

        return redirect()->route('super_admin.announcement')
                 ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        // optional: delete files pag dinelete ang record
        if ($announcement->image && Storage::disk('public')->exists($announcement->image)) {
            Storage::disk('public')->delete($announcement->image);
        }
        if ($announcement->attachment && Storage::disk('public')->exists($announcement->attachment)) {
            Storage::disk('public')->delete($announcement->attachment);
        }

        $announcement->delete();

        return redirect()->route('super_admin.announcement')
                 ->with('success', 'Announcement deleted successfully.');
    }

// ==== Admin Users ====
public function admin()
    {
        $user = auth()->user(); // current logged-in user

        $announcements = Announcement::latest()
            ->where(function ($query) use ($user) {
                $query->where('target_role', 'all') // visible sa lahat
                      ->orWhere('target_role', $user->role); // visible sa role nila
            })
            ->paginate(10);
            return view('admin.announcement', compact('announcements'));
    } 
    public function adminstore(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'target_role' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:5120',
        ]);

        $imagePath = null;
        $attachmentPath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcements/images', 'public');
        }

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('announcements/files', 'public');
        }

        Announcement::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'content'     => $request->content,
            'target_role' => $request->target_role,
            'image'       => $imagePath,
            'attachment'  => $attachmentPath,
        ]);

        return redirect()->route('admin.announcement')
                 ->with('success', 'Announcement created successfully.');
    }

     public function adminupdate(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'target_role' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:5120',
        ]);

        $data = $request->only('title', 'content', 'target_role');

        if ($request->hasFile('image')) {
            // delete old image kung meron
            if ($announcement->image && Storage::disk('public')->exists($announcement->image)) {
                Storage::disk('public')->delete($announcement->image);
            }
            $data['image'] = $request->file('image')->store('announcements/images', 'public');
        }

        if ($request->hasFile('attachment')) {
            // delete old attachment kung meron
            if ($announcement->attachment && Storage::disk('public')->exists($announcement->attachment)) {
                Storage::disk('public')->delete($announcement->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('announcements/files', 'public');
        }

        $announcement->update($data);

        return redirect()->route('admin.announcement')
                 ->with('success', 'Announcement updated successfully.');
    }

     public function admindestroy(Announcement $announcement)
    {
        // optional: delete files pag dinelete ang record
        if ($announcement->image && Storage::disk('public')->exists($announcement->image)) {
            Storage::disk('public')->delete($announcement->image);
        }
        if ($announcement->attachment && Storage::disk('public')->exists($announcement->attachment)) {
            Storage::disk('public')->delete($announcement->attachment);
        }

        $announcement->delete();

        return redirect()->route('admin.announcement')
                 ->with('success', 'Announcement deleted successfully.');
    }

// ==== Staff ========

 public function staffindex()
    {
        $user = auth()->user(); // current logged-in user

        $announcements = Announcement::latest()
            ->where(function ($query) use ($user) {
                $query->where('target_role', 'all') // visible sa lahat
                      ->orWhere('target_role', $user->role); // visible sa role nila
            })
            ->paginate(10);
            return view('staff.announcement', compact('announcements'));
    } 
    public function staffstore(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string', 
            'target_role' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:5120',
        ]);

        $imagePath = null;
        $attachmentPath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcements/images', 'public');
        }

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('announcements/files', 'public');
        }

        Announcement::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'content'     => $request->content,
            'target_role' => $request->target_role,
            'image'       => $imagePath,
            'attachment'  => $attachmentPath,
        ]);

        return redirect()->route('staff.announcement')
                 ->with('success', 'Announcement created successfully.');
    }

     public function staffupdate(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'target_role' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:5120',
        ]);

        $data = $request->only('title', 'content', 'target_role');

        if ($request->hasFile('image')) {
            // delete old image kung meron
            if ($announcement->image && Storage::disk('public')->exists($announcement->image)) {
                Storage::disk('public')->delete($announcement->image);
            }
            $data['image'] = $request->file('image')->store('announcements/images', 'public');
        }

        if ($request->hasFile('attachment')) {
            // delete old attachment kung meron
            if ($announcement->attachment && Storage::disk('public')->exists($announcement->attachment)) {
                Storage::disk('public')->delete($announcement->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('announcements/files', 'public');
        }

        $announcement->update($data);

        return redirect()->route('staff.announcement')
                 ->with('success', 'Announcement updated successfully.');
    }

     public function staffdestroy(Announcement $announcement)
    {
        // optional: delete files pag dinelete ang record
        if ($announcement->image && Storage::disk('public')->exists($announcement->image)) {
            Storage::disk('public')->delete($announcement->image);
        }
        if ($announcement->attachment && Storage::disk('public')->exists($announcement->attachment)) {
            Storage::disk('public')->delete($announcement->attachment);
        }

        $announcement->delete();

        return redirect()->route('staff.announcement')
                 ->with('success', 'Announcement deleted successfully.');
    }
}
