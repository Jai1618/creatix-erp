<?php

namespace App\Contracts\Student;

/**
 * LmsServiceInterface — Single Responsibility / Interface Segregation.
 * Defines the contract for all LMS operations a student can perform.
 */
interface LmsServiceInterface
{
    public function getAllCourses(int $studentId): array;
    public function getCourseById(string $courseId, int $studentId): ?array;
    public function getLessonById(string $courseId, string $lessonId, int $studentId): ?array;
    public function getQuizByModuleId(string $courseId, string $moduleId, int $studentId): ?array;
    public function markLessonComplete(string $courseId, string $lessonId, int $studentId): array;
    public function submitQuiz(string $courseId, string $moduleId, int $studentId, array $answers): array;
}
