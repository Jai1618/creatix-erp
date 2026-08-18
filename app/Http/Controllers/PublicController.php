<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Branch;
use App\Models\Lead;
use App\Contracts\HeroSlideServiceInterface;
use App\Contracts\TestimonialServiceInterface;
use App\Contracts\FaqServiceInterface;
use App\Contracts\GalleryServiceInterface;
use App\Contracts\SiteSettingServiceInterface;

/**
 * PublicController — Serves all public-facing website pages.
 *
 * SOLID:
 * - SRP: HTTP orchestration only. No business logic — all delegated to services.
 * - DIP: Depends on service interfaces. AppServiceProvider wires concrete classes.
 */
class PublicController extends Controller
{
    public function __construct(
        private readonly HeroSlideServiceInterface   $heroSlideService,
        private readonly TestimonialServiceInterface $testimonialService,
        private readonly FaqServiceInterface         $faqService,
        private readonly GalleryServiceInterface     $galleryService,
        private readonly SiteSettingServiceInterface $settingService,
    ) {}

    /**
     * Home page — fully dynamic: hero slides, stats, testimonials, FAQs, gallery from DB.
     */
    public function home()
    {
        $courses = Course::with(['batches' => function ($q) {
            $q->where('status', 'upcoming')->orderBy('start_date', 'asc');
        }])
        ->where('is_active', true)
        ->get();

        $categories = Course::where('is_active', true)
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        $upcomingBatches = Batch::with('course')
            ->where('status', 'upcoming')
            ->orderBy('start_date', 'asc')
            ->take(6)
            ->get();

        return Inertia::render('Public/Home', [
            'courses'         => $courses,
            'categories'      => $categories,
            'upcomingBatches' => $upcomingBatches,
            // Dynamic website content — from DB via services
            'heroSlides'      => $this->heroSlideService->getActiveSlides(),
            'testimonials'    => $this->testimonialService->getActive(9),
            'faqs'            => $this->faqService->getActive(),
            'galleryImages'   => $this->galleryService->getActive(null, 9),
            'siteStats'       => $this->settingService->getStats(),
        ]);
    }

    /**
     * Courses directory — search, category, mode, level, sort.
     */
    public function courses(Request $request)
    {
        $query = Course::with(['batches' => function ($q) {
            $q->where('status', 'upcoming')->orderBy('start_date', 'asc');
        }])->where('is_active', true);

        // Search
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Category Filter
        if ($category = $request->query('category')) {
            if ($category !== 'all' && $category !== 'All') {
                $query->where('category', $category);
            }
        }

        // Mode Filter
        if ($mode = $request->query('mode')) {
            if ($mode !== 'all') {
                $query->where('mode', $mode);
            }
        }

        // Sort
        $sort = $request->query('sort', 'popular');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('fee_amount', 'asc');
                break;
            case 'price_high':
                $query->orderBy('fee_amount', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'duration':
                $query->orderBy('duration_months', 'asc');
                break;
            default: // popular
                $query->orderBy('id', 'asc');
                break;
        }

        $courses = $query->get();

        $allCategories = Course::where('is_active', true)
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        return Inertia::render('Public/Courses', [
            'courses'       => $courses,
            'categories'    => $allCategories,
            'filters'       => [
                'search'   => $request->query('search', ''),
                'category' => $request->query('category', 'all'),
                'mode'     => $request->query('mode', 'all'),
                'sort'     => $sort,
            ],
        ]);
    }

    /**
     * Course details page by ID or Code.
     */
    public function courseDetail($id)
    {
        $course = Course::with(['batches' => function ($q) {
            $q->where('status', 'upcoming')->orderBy('start_date', 'asc');
        }])
        ->where('is_active', true)
        ->where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id)->orWhere('code', $id);
            } else {
                $q->where('code', $id);
            }
        })
        ->first();

        if (!$course) {
            // Fallback to first course if not found
            $course = Course::with('batches')->first();
        }

        // Related courses in same category or popular
        $relatedCourses = Course::where('id', '!=', $course?->id ?? 0)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return Inertia::render('Public/CourseDetail', [
            'course'         => $course,
            'relatedCourses' => $relatedCourses,
        ]);
    }

    /**
     * About Institute page.
     */
    public function about()
    {
        $branches = Branch::where('is_active', true)->get();

        return Inertia::render('Public/About', [
            'branches' => $branches,
        ]);
    }

    /**
     * Admissions & Scholarship page.
     */
    public function admissions()
    {
        $courses = Course::with(['batches' => function ($q) {
            $q->where('status', 'upcoming')->orderBy('start_date', 'asc');
        }])->where('is_active', true)->get();

        return Inertia::render('Public/Admissions', [
            'courses' => $courses,
        ]);
    }

    /**
     * Contact Us page.
     */
    public function contact()
    {
        $branches = Branch::where('is_active', true)->get();

        return Inertia::render('Public/Contact', [
            'branches'    => $branches,
            'siteContact' => $this->settingService->getGroup('contact'),
        ]);
    }

    /**
     * Store instant demo booking / counseling inquiry into CRM Leads.
     */
    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:150',
            'email'          => 'required|email|max:150',
            'phone'          => 'required|string|max:20',
            'course_id'      => 'nullable|exists:courses,id',
            'course_name'    => 'nullable|string|max:150',
            'mode'           => 'nullable|string|in:online,offline,hybrid',
            'preferred_time' => 'nullable|string|max:100',
            'message'        => 'nullable|string|max:1000',
        ]);

        $branch = Branch::first();

        $lead = Lead::create([
            'branch_id'       => $branch?->id ?? 1,
            'name'            => $validated['name'],
            'email'           => $validated['email'],
            'phone'           => $validated['phone'],
            'source'          => 'website_inquiry',
            'status'          => 'new',
            'notes'           => ($validated['course_name'] ? "Course: {$validated['course_name']}. " : "") .
                                 ($validated['mode'] ? "Mode: {$validated['mode']}. " : "") .
                                 ($validated['preferred_time'] ? "Time: {$validated['preferred_time']}. " : "") .
                                 ($validated['message'] ?? ''),
        ]);

        return redirect()->back()->with('success', 'Thank you! Your demo class & counseling request has been received. Our senior academic counselor will call you within 15 minutes.');
    }
}
