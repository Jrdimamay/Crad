<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PublishedResearch;
use App\Models\ResearchDefense;

class PublishedResearchController extends Controller
{
     public function index()
    {
        // Kunin lahat ng approved defenses
        $approvedDefenses = ResearchDefense::where('status', 'Approved')->get();
        return view('super_admin.approve_module', compact('approvedDefenses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'nullable|string',
            'researchers' => 'required|array',
            'defense_id' => 'required|exists:research_defenses,id',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
            'dataset_file' => 'nullable|file|max:51200',
        ]);
        
        // save published research
        $published = new PublishedResearch();
        $published->title = $validated['title'];
        $published->abstract = $validated['abstract'] ?? null;
        $published->researchers = json_encode($validated['researchers']);
        $published->research_defense_id = $validated['defense_id'];
      

       if ($request->hasFile('pdf_file')) {
    $published->pdf_path = $request->file('pdf_file')->store('published_pdfs', 'public');
}

if ($request->hasFile('dataset_file')) {
    $published->dataset_path = $request->file('dataset_file')->store('published_datasets', 'public');
}


        $published->save();

        // burahin lang appointments, wag burahin research defense
        Appointment::where('research_defense_id', $validated['defense_id'])->delete();

        return response()->json(['message' => 'Research successfully published!']);
    }

 public function repository()
    {
        $publishedResearches = PublishedResearch::all();
        return view('super_admin.publish_repository', compact('publishedResearches'));
    }

    // Show single research with PDF/Dataset
    public function show($id)
    {
        $research = PublishedResearch::findOrFail($id);

        // Ensure researchers is array
        $research->researchers = is_array($research->researchers)
            ? $research->researchers
            : json_decode($research->researchers ?? '[]', true);

        return view('super_admin.view', compact('research'));
    }


public function adminrepository()
{
   $publishedResearches = PublishedResearch::all(); // o orderBy('created_at', 'desc')
    return view('admin.publishrepository', compact('publishedResearches'));
}
public function adminshow($id)
{
    $research = \App\Models\PublishedResearch::findOrFail($id);

    // siguraduhin na array ang researchers
    $research->researchers = is_array($research->researchers)
        ? $research->researchers
        : json_decode($research->researchers ?? '[]', true);

    return view('admin.view', compact('research'));
}
}
