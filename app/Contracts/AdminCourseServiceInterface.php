<?php

namespace App\Contracts;

use App\Models\Course;
use App\Models\Batch;

/**
 * AdminCourseServiceInterface — Contract for courses and batches data and CRUD management.
 */
interface AdminCourseServiceInterface
{
    public function getCourses(?string $search = null): object;
    public function getCourseStats(): array;
    public function getBatchesList(?string $search = null): object;

    public function createCourse(array $data): Course;
    public function updateCourse(int $id, array $data): Course;
    public function deleteCourse(int $id): bool;

    public function createBatch(array $data): Batch;
    public function updateBatch(int $id, array $data): Batch;
    public function deleteBatch(int $id): bool;
}
