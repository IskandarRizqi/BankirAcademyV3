<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ClassesModel;
use App\Models\ClassPricingModel;
use App\Models\InstructorModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ClassCreationController extends Controller
{
    public function instructors(): JsonResponse
    {
        $instructors = InstructorModel::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'title'])
            ->map(fn (InstructorModel $instructor) => [
                'id' => (int) $instructor->id,
                'name' => $instructor->name,
                'title' => $instructor->title,
            ])
            ->values();

        return response()->json([
            'success' => true,
            'data' => $instructors,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'instructor_ids' => ['required', 'array', 'min:1'],
            'instructor_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('instructor', 'id')->where(fn ($query) => $query->where('status', 1)),
            ],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:100'],
            'sub_categories' => ['nullable', 'array'],
            'sub_categories.*' => ['string', 'max:100'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'image_mobile' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'participant_limit' => ['sometimes', 'integer', 'min:1', 'max:999'],
            'date_start' => ['nullable', 'date_format:Y-m-d'],
            'date_end' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_start'],
            'class_date' => ['nullable', 'date_format:Y-m-d'],
            'class_types' => ['sometimes', 'array', 'min:1'],
            'class_types.*' => ['required', Rule::in(['BANK', 'BPR', 'KOPERASI', 'LEMABAGA KEUANGAN MICRO (LKM)'])],
            'audiences' => ['sometimes', 'array', 'min:1'],
            'audiences.*' => ['required', Rule::in(['CALON_BANKIR', 'BANKIR', 'BOOTCAMP_BANKIR', 'MANAGEMENT_TRAINEE'])],
            'level' => ['sometimes', 'integer', 'between:1,3'],
            'mode' => ['sometimes', 'integer', Rule::in([0, 1])],
            'start_time' => ['nullable', 'date_format:H:i'],
            'location' => ['nullable', 'string', 'max:1000'],
            'points' => ['sometimes', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_iht' => ['sometimes', 'boolean'],
        ]);

        $desktopImage = $request->file('image')->store('classes', 'public');
        $mobileImage = $request->file('image_mobile')?->store('classes', 'public') ?: $desktopImage;

        try {
            $class = DB::transaction(function () use ($validated, $desktopImage, $mobileImage) {
                $class = ClassesModel::create([
                    'title' => $validated['title'],
                    'slug' => $this->uniqueSlug($validated['title']),
                    'instructor' => json_encode(array_values($validated['instructor_ids'])),
                    'category' => $validated['category'],
                    'sub_category' => json_encode($validated['sub_categories'] ?? []),
                    'tags' => json_encode($validated['tags'] ?? []),
                    'image' => Storage::disk('public')->url($desktopImage),
                    'image_mobile' => Storage::disk('public')->url($mobileImage),
                    'content' => $validated['content'],
                    'unique_id' => (string) Str::uuid(),
                    'participant_limit' => $validated['participant_limit'] ?? 13,
                    'date_start' => $validated['date_start'] ?? null,
                    'date_end' => $validated['date_end'] ?? null,
                    'class_date' => $validated['class_date'] ?? null,
                    'tipe' => json_encode($validated['class_types'] ?? ['BANK']),
                    'level' => $validated['level'] ?? 1,
                    'jenis' => json_encode($validated['audiences'] ?? ['CALON_BANKIR']),
                    'og' => json_encode([
                        'title' => $validated['title'],
                        'description' => Str::limit(strip_tags($validated['content']), 160),
                    ]),
                    'meta' => json_encode([]),
                    'status' => 0,
                    'poin' => $validated['points'] ?? 0,
                    'kategori' => $validated['mode'] ?? 0,
                    'jam_acara' => $validated['start_time'] ?? null,
                    'lokasi' => $validated['location'] ?? null,
                    'iht' => $validated['is_iht'] ?? false,
                ]);

                ClassPricingModel::create([
                    'class_id' => $class->id,
                    'price' => $validated['price'],
                    'promo' => 0,
                    'gratis' => (float) $validated['price'] === 0.0 ? 1 : 0,
                    'discount_type' => 'nominal',
                    'discount_value' => 0,
                ]);

                return $class;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete(array_filter([$desktopImage, $mobileImage]));

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => 'Kelas berhasil dibuat sebagai draft. Aktifkan kelas melalui admin setelah diperiksa.',
            'data' => [
                'id' => $class->id,
                'title' => $class->title,
                'slug' => $class->slug,
                'status' => 'draft',
                'url' => route('frontend.class.detail', ['slug' => $class->slug]),
            ],
        ], 201);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'kelas';
        $slug = $base;
        $suffix = 2;

        while (ClassesModel::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
