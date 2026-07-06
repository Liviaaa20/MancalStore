<?php

namespace App\Http\Controllers;

use App\Models\OrderFile;
use Illuminate\Support\Facades\Storage;

class OrderFileController extends Controller
{
    public function destroy(OrderFile $file)
    {
        Storage::disk('public')->delete($file->file_path);
        $file->delete();

        return back()->with('success', 'File desain berhasil dihapus.');
    }
}
