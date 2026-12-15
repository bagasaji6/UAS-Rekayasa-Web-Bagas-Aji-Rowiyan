<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $path)
    {
        $file = Storage::disk('public')->path($path);

        abort_unless(is_file($file), 404);

        return response()->file($file);
    }
}
