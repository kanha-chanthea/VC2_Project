<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFileRequest;
use App\Models\FileUpload;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    // For the file upload, that we can upload a file
    public function index()
    {
        return $this->respondOk(FileUpload::all(), 'Files retrieved successfully.');
    }

    // Upload a file
    public function store(StoreFileRequest $request)
    {
        $path = $request->file('file')->store('uploads', 'public');

        $file = FileUpload::create([
            'name' => $request->name,
            'file_path' => $path,
        ]);

        return $this->respondCreated('File uploaded successfully', $file);
    }

    // Get one file
    public function show($id)
    {
        $file = FileUpload::find($id);

        if (! $file) {
            return $this->respondNotFound('File not found.');
        }

        return $this->respondOk($file, 'File retrieved successfully.');
    }

    // Delete a file
    public function destroy($id)
    {
        $file = FileUpload::withoutGlobalScope('not_deleted')->find($id);

        if (! $file || $file->is_deleted) {
            return $this->respondNotFound('File not found.');
        }

        Storage::disk('public')->delete($file->file_path);

        $file->update(['is_deleted' => true]);

        return $this->respondSuccess('File deleted successfully');
    }
}
