<?php

namespace App\Services\Admin;

use App\Contracts\AdminCourseServiceInterface;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Branch;

/**
 * AdminCourseService — Manages courses & batch queries, stats, and CRUD for Admin portal.
 */
class AdminCourseService implements AdminCourseServiceInterface
{
    public function getCourses(?string $search = null): object
    {
        $query = Course::withCount(['batches', 'leads'])->latest('id');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        return $query->get();
    }

    public function getCourseStats(): array
    {
        return [
            'total_courses'  => Course::count(),
            'active_batches' => Batch::where('status', 'active')->count(),
            'total_batches'  => Batch::count(),
        ];
    }

    public function getBatchesList(?string $search = null): object
    {
        $query = Batch::with(['course', 'branch'])->latest('id');
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
        return $query->get();
    }

    public function createCourse(array $data): Course
    {
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        if (empty($data['branch_id'])) {
            $data['branch_id'] = Branch::first()?->id ?? 1;
        }

        if (isset($data['total_fee']) && !isset($data['fee_amount'])) {
            $data['fee_amount'] = $data['total_fee'];
        }

        return Course::create($data);
    }

    public function updateCourse(int $id, array $data): Course
    {
        $course = Course::findOrFail($id);

        if (isset($data['total_fee']) && !isset($data['fee_amount'])) {
            $data['fee_amount'] = $data['total_fee'];
        }

        $course->update($data);
        return $course;
    }

    public function deleteCourse(int $id): bool
    {
        $course = Course::findOrFail($id);
        return (bool) $course->delete();
    }

    public function createBatch(array $data): Batch
    {
        if (empty($data['status'])) {
            $data['status'] = 'upcoming';
        }

        if (empty($data['branch_id'])) {
            $course = Course::find($data['course_id']);
            $data['branch_id'] = $course?->branch_id ?? Branch::first()?->id ?? 1;
        }

        return Batch::create($data);
    }

    public function updateBatch(int $id, array $data): Batch
    {
        $batch = Batch::findOrFail($id);
        $batch->update($data);
        return $batch;
    }

    public function deleteBatch(int $id): bool
    {
        $batch = Batch::findOrFail($id);
        return (bool) $batch->delete();
    }
}
