<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EditorImageController extends Controller
{
    /**
     * Store an image uploaded from the rich text editor.
     *
     * The response shape ({ url }) is required by CKEditor's SimpleUploadAdapter.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'upload' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ], [
            'upload.required' => 'تصویری انتخاب نشده است.',
            'upload.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'upload.mimes' => 'فرمت تصویر باید jpg، png، webp یا gif باشد.',
            'upload.max' => 'حجم تصویر نباید بیشتر از ۴ مگابایت باشد.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => [
                    'message' => $validator->errors()->first('upload'),
                ],
            ], 422);
        }

        $path = $request->file('upload')->store('uploads/editor', 'public');

        return response()->json([
            'url' => Storage::disk('public')->url($path),
        ]);
    }
}
