<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $documents = Document::with('uploader')
            ->when(! $user->hasAnyRole(['super_admin', 'admin', 'hr_manager']), function ($q) use ($user) {
                $q->whereIn('access_level', ['public', 'staff'])
                  ->orWhere('uploaded_by', $user->id);
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15);

        return view('documents.index', compact('documents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:employee,guest,training,event,asset,finance,organization'],
            'access_level' => ['required', 'in:public,staff,restricted,private'],
            'file' => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg,txt,csv'],
            'description' => ['nullable', 'string'],
        ]);

        $file = $request->file('file');
        $path = $file->store('documents', 'local');

        $doc = Document::create([
            'title' => $data['title'],
            'category' => $data['category'],
            'access_level' => $data['access_level'],
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
            'description' => $data['description'] ?? null,
        ]);

        AuditService::log('document.uploaded', $doc);

        return back()->with('success', "Document '{$doc->title}' uploaded.");
    }

    public function download(Document $document): StreamedResponse
    {
        $user = auth()->user();
        if (in_array($document->access_level, ['restricted', 'private'], true)
            && ! $user->hasAnyRole(['super_admin', 'admin', 'hr_manager', 'finance_officer'])
            && $document->uploaded_by !== $user->id) {
            abort(403, 'You are not authorized to access this protected document.');
        }

        return Storage::disk('local')->download($document->file_path, $document->file_name);
    }
}
