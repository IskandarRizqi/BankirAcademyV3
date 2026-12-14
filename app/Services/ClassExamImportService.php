<?php

namespace App\Services;

use App\Models\ClassExamModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClassExamImportService
{
    public function persist(array $exams): void
    {
        DB::transaction(function () use ($exams): void {
            foreach ($exams as $data) {
                ClassExamModel::create([
                    'class_id' => $data['class_id'],
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'questions' => $data['questions'],
                    'public_token' => Str::random(48),
                    'status' => $data['status'],
                ]);
            }
        });
    }
}
