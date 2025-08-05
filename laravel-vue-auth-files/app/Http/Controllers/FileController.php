<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;

class FileController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // до 10 МБ
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('uploads', 'public');

        File::create([
            'original_name' => $uploadedFile->getClientOriginalName(),
            'stored_path' => $path,
        ]);

        return redirect()->back()->with('success', 'Файл успешно загружен!');
    }
}
