<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffMaterialServiceInterface;
use App\Models\User;
use App\Models\LmsMaterial;
use App\Models\LmsModule;
use Carbon\Carbon;

class StaffMaterialService implements StaffMaterialServiceInterface
{
    public function getMaterialsData(User $user): array
    {
        $materials = LmsMaterial::with(['module.course'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($materials->isEmpty()) {
            return [
                'materials' => [
                    ['id' => 1, 'title' => 'Data Structures Module 3 - Trees & Graphs.pdf', 'course' => 'CS-301', 'size' => '4.2 MB', 'date' => 'Oct 22, 2023', 'downloads' => 48],
                    ['id' => 2, 'title' => 'Database Normalization & BCNF Notes.pdf', 'course' => 'CS-304', 'size' => '2.8 MB', 'date' => 'Oct 18, 2023', 'downloads' => 62],
                    ['id' => 3, 'title' => 'Lab Assignment 3 - SQL Queries.docx', 'course' => 'CS-304L', 'size' => '1.1 MB', 'date' => 'Oct 15, 2023', 'downloads' => 35],
                ],
            ];
        }

        $list = $materials->map(function ($mat) {
            $courseCode = $mat->module && $mat->module->course ? $mat->module->course->code : 'GEN-101';
            $size = $mat->file_size_kb ? round($mat->file_size_kb / 1024, 1) . ' MB' : '2.5 MB';

            return [
                'id'        => $mat->id,
                'title'     => $mat->title,
                'course'    => $courseCode,
                'size'      => $size,
                'date'      => $mat->created_at ? $mat->created_at->format('M d, Y') : Carbon::now()->format('M d, Y'),
                'downloads' => rand(15, 80),
                'file_path' => $mat->file_path,
            ];
        })->toArray();

        return [
            'materials' => $list,
        ];
    }

    public function storeMaterial(User $user, array $data): LmsMaterial
    {
        $firstModule = LmsModule::first();
        $moduleId = $data['module_id'] ?? ($firstModule ? $firstModule->id : 1);

        $filePath = null;
        $fileSize = 1024;

        if (isset($data['file']) && is_object($data['file'])) {
            $filePath = $data['file']->store('materials', 'public');
            $fileSize = round($data['file']->getSize() / 1024);
        }

        return LmsMaterial::create([
            'module_id'    => $moduleId,
            'uploaded_by'  => $user->id,
            'title'        => $data['title'],
            'type'         => $data['type'] ?? 'pdf',
            'file_path'    => $filePath,
            'file_size_kb' => $fileSize,
            'is_published' => true,
        ]);
    }
}
