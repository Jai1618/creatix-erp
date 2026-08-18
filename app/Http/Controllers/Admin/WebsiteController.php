<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\HeroSlideServiceInterface;
use App\Contracts\TestimonialServiceInterface;
use App\Contracts\FaqServiceInterface;
use App\Contracts\GalleryServiceInterface;
use App\Contracts\SiteSettingServiceInterface;
use App\Contracts\AdminCourseServiceInterface;

use App\Http\Requests\Website\StoreHeroSlideRequest;
use App\Http\Requests\Website\UpdateHeroSlideRequest;
use App\Http\Requests\Website\StoreTestimonialRequest;
use App\Http\Requests\Website\StoreFaqRequest;
use App\Http\Requests\Website\StoreGalleryImageRequest;
use App\Http\Requests\Website\UpdateSiteSettingsRequest;

use App\Services\Website\FaqService;
use App\Services\Website\GalleryService;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * WebsiteController — Admin controller for managing public website content.
 *
 * SOLID:
 * - SRP: Handles HTTP orchestration ONLY for website content. No business logic here.
 * - DIP: Depends on 6 service interfaces. AppServiceProvider wires implementations.
 * - OCP: Adding a new content type = new routes + new method. Existing methods untouched.
 *
 * Thin Controller Pattern: Every method = validate → delegate to service → respond.
 */
class WebsiteController extends Controller
{
    public function __construct(
        private readonly HeroSlideServiceInterface   $heroSlideService,
        private readonly TestimonialServiceInterface $testimonialService,
        private readonly FaqServiceInterface         $faqService,
        private readonly GalleryServiceInterface     $galleryService,
        private readonly SiteSettingServiceInterface $settingService,
        private readonly AdminCourseServiceInterface $courseService,
    ) {}

    // ═══════════════════════════════════════════════════════════════════════
    // HERO SLIDES
    // ═══════════════════════════════════════════════════════════════════════

    public function heroSlides()
    {
        return Inertia::render('Admin/Website/HeroSlides', [
            'slides'  => $this->heroSlideService->getAllSlides(),
            'courses' => $this->courseService->getCourses(),
        ]);
    }

    public function heroSlideStore(StoreHeroSlideRequest $request)
    {
        $this->heroSlideService->create($request->validated());
        return redirect()->back()->with('success', 'Hero slide created successfully.');
    }

    public function heroSlideUpdate(UpdateHeroSlideRequest $request, int $id)
    {
        $this->heroSlideService->update($id, $request->validated());
        return redirect()->back()->with('success', 'Hero slide updated successfully.');
    }

    public function heroSlideDelete(int $id)
    {
        $this->heroSlideService->delete($id);
        return redirect()->back()->with('success', 'Hero slide deleted.');
    }

    public function heroSlideReorder(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        $this->heroSlideService->reorder($request->ids);
        return response()->json(['success' => true]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // TESTIMONIALS
    // ═══════════════════════════════════════════════════════════════════════

    public function testimonials()
    {
        return Inertia::render('Admin/Website/Testimonials', [
            'testimonials' => $this->testimonialService->getAll(),
            'courses'      => $this->courseService->getCourses(),
        ]);
    }

    public function testimonialStore(StoreTestimonialRequest $request)
    {
        $this->testimonialService->create($request->validated());
        return redirect()->back()->with('success', 'Testimonial added successfully.');
    }

    public function testimonialUpdate(StoreTestimonialRequest $request, int $id)
    {
        $this->testimonialService->update($id, $request->validated());
        return redirect()->back()->with('success', 'Testimonial updated successfully.');
    }

    public function testimonialDelete(int $id)
    {
        $this->testimonialService->delete($id);
        return redirect()->back()->with('success', 'Testimonial deleted.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // FAQs
    // ═══════════════════════════════════════════════════════════════════════

    public function faqs()
    {
        return Inertia::render('Admin/Website/Faqs', [
            'faqs'       => $this->faqService->getAll(),
            'categories' => $this->faqService->getCategories(),
        ]);
    }

    public function faqStore(StoreFaqRequest $request)
    {
        $this->faqService->create($request->validated());
        return redirect()->back()->with('success', 'FAQ created successfully.');
    }

    public function faqUpdate(StoreFaqRequest $request, int $id)
    {
        $this->faqService->update($id, $request->validated());
        return redirect()->back()->with('success', 'FAQ updated successfully.');
    }

    public function faqDelete(int $id)
    {
        $this->faqService->delete($id);
        return redirect()->back()->with('success', 'FAQ deleted.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // GALLERY
    // ═══════════════════════════════════════════════════════════════════════

    public function gallery()
    {
        return Inertia::render('Admin/Website/Gallery', [
            'images'     => $this->galleryService->getAll(),
            'categories' => GalleryService::CATEGORIES,
        ]);
    }

    public function galleryStore(StoreGalleryImageRequest $request)
    {
        $this->galleryService->create($request->validated());
        return redirect()->back()->with('success', 'Image added to gallery.');
    }

    public function galleryUpdate(StoreGalleryImageRequest $request, int $id)
    {
        $this->galleryService->update($id, $request->validated());
        return redirect()->back()->with('success', 'Gallery image updated.');
    }

    public function galleryDelete(int $id)
    {
        $this->galleryService->delete($id);
        return redirect()->back()->with('success', 'Image removed from gallery.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // SITE SETTINGS
    // ═══════════════════════════════════════════════════════════════════════

    public function siteSettings()
    {
        return Inertia::render('Admin/Website/SiteSettings', [
            'settingsGroups' => $this->settingService->getAllGrouped(),
        ]);
    }

    public function siteSettingsUpdate(UpdateSiteSettingsRequest $request)
    {
        $this->settingService->bulkUpdate($request->validated()['settings']);
        return redirect()->back()->with('success', 'Site settings saved successfully.');
    }
}
