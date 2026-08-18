<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\SiteSetting;

/**
 * WebsiteContentSeeder — Seeds default website content for all 5 dynamic tables.
 *
 * Run: php artisan db:seed --class=WebsiteContentSeeder
 * Safe to re-run: updateOrCreate used for settings, createMany for others (idempotent via truncate).
 */
class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedHeroSlides();
        $this->seedTestimonials();
        $this->seedFaqs();
        $this->seedGallery();
        $this->seedSiteSettings();
    }

    private function seedHeroSlides(): void
    {
        HeroSlide::truncate();

        $slides = [
            [
                'title'          => 'Master Full-Stack & GenAI Architecture',
                'headline'       => 'Master Full-Stack &',
                'highlight_text' => 'GenAI Architecture',
                'subtitle'       => 'Transform into a 10x Full-Stack Product Engineer. Build scalable microservices, Next.js 15 apps, and production-grade LLM workflows with 1:1 FAANG mentorship.',
                'tag_text'       => '🚀 Flagship Tech Bootcamp 2026',
                'badge_text'     => '98.4% Placement Track Record',
                'bg_image_url'   => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1600&auto=format&fit=crop',
                'accent_color'   => '#00A3FF',
                'tech_badges'    => ['React 19', 'Next.js 15', 'Node.js', 'MongoDB', 'Docker', 'AWS'],
                'stats'          => [
                    ['label' => 'Highest Package', 'value' => '32.5 LPA'],
                    ['label' => 'Avg CTC Hike',    'value' => '145%'],
                    ['label' => 'Hiring Partners', 'value' => '180+'],
                ],
                'rating_text'    => '4.95/5 (420+ Reviews)',
                'next_batch_date'=> 'Sep 1, 2026',
                'sort_order'     => 0,
                'is_active'      => true,
            ],
            [
                'title'          => 'Build Autonomous AI, PyTorch & LLMs',
                'headline'       => 'Build Autonomous AI,',
                'highlight_text' => 'PyTorch & LLMs',
                'subtitle'       => 'From Deep Neural Networks and Transformers to fine-tuning Llama 3 and deploying multi-modal RAG systems on enterprise GPU clusters.',
                'tag_text'       => '🧠 Elite AI & Machine Learning Fellowship',
                'badge_text'     => 'ISO Accredited AI Lab',
                'bg_image_url'   => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?q=80&w=1600&auto=format&fit=crop',
                'accent_color'   => '#E52E2E',
                'tech_badges'    => ['PyTorch', 'Transformers', 'LangChain', 'Pinecone', 'FastAPI', 'MLflow'],
                'stats'          => [
                    ['label' => 'Cloud GPU Labs',   'value' => '24/7 Access'],
                    ['label' => 'AI Projects',      'value' => '10 Labs'],
                    ['label' => 'Research Mentors', 'value' => 'DeepMind/IISc'],
                ],
                'rating_text'    => '4.98/5 (380+ Reviews)',
                'next_batch_date'=> 'Sep 5, 2026',
                'sort_order'     => 1,
                'is_active'      => true,
            ],
            [
                'title'          => 'Cloud DevOps, K8s & Cyber Security',
                'headline'       => 'Cloud DevOps, K8s &',
                'highlight_text' => 'Cyber Security',
                'subtitle'       => 'Master Terraform IaC, Amazon EKS, GitOps with ArgoCD, and battle-tested offensive penetration testing inside live cyber range sandboxes.',
                'tag_text'       => '🛡️ Enterprise Infrastructure & Defense',
                'badge_text'     => 'Govt & Industry Certified',
                'bg_image_url'   => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=1600&auto=format&fit=crop',
                'accent_color'   => '#00A3FF',
                'tech_badges'    => ['AWS Cloud', 'Kubernetes', 'Terraform', 'Burp Suite', 'Splunk', 'Kali Linux'],
                'stats'          => [
                    ['label' => 'Live Cyber Range',     'value' => '100% Hands-on'],
                    ['label' => 'Certifications',       'value' => 'CKA & CEH'],
                    ['label' => 'Placement Partners',   'value' => 'Top MNCs'],
                ],
                'rating_text'    => '4.94/5 (510+ Reviews)',
                'next_batch_date'=> 'Sep 12, 2026',
                'sort_order'     => 2,
                'is_active'      => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }
    }

    private function seedTestimonials(): void
    {
        Testimonial::truncate();

        $testimonials = [
            ['name' => 'Arjun Sharma',    'role' => 'Senior SDE at Google',   'company' => 'Google',    'content' => 'Creatix transformed my career completely. The 1:1 mentorship with FAANG engineers and real-world project exposure helped me crack the Google interview in my first attempt.',        'rating' => 5.0, 'batch_year' => 2024, 'is_featured' => true,  'sort_order' => 0],
            ['name' => 'Priya Patel',     'role' => 'ML Engineer at Microsoft','company' => 'Microsoft', 'content' => 'The AI/ML course at Creatix is unparalleled. We worked with actual GPU clusters and built production RAG systems. The research mentors from IISc are world-class.',             'rating' => 5.0, 'batch_year' => 2024, 'is_featured' => true,  'sort_order' => 1],
            ['name' => 'Rahul Verma',     'role' => 'DevOps Lead at Amazon',  'company' => 'Amazon',    'content' => 'The Cloud DevOps program gave me hands-on Kubernetes and Terraform skills that I use daily at Amazon. The placement support was exceptional — got 3 offers in 2 weeks!',        'rating' => 4.9, 'batch_year' => 2025, 'is_featured' => true,  'sort_order' => 2],
            ['name' => 'Sneha Gupta',     'role' => 'Product Manager at Razorpay','company' => 'Razorpay','content' => 'Creatix not only taught me tech but also product thinking. The instructors are industry practitioners, not just academics. Worth every rupee invested.',                   'rating' => 4.8, 'batch_year' => 2024, 'is_featured' => false, 'sort_order' => 3],
            ['name' => 'Vikram Singh',    'role' => 'Full-Stack Dev at Swiggy','company' => 'Swiggy',   'content' => 'Started with zero coding knowledge. After 6 months at Creatix, I landed a 14 LPA package at Swiggy. The curriculum is industry-current and the mock interviews were invaluable.', 'rating' => 5.0, 'batch_year' => 2025, 'is_featured' => false, 'sort_order' => 4],
            ['name' => 'Kavya Reddy',     'role' => 'AI Researcher at NVIDIA', 'company' => 'NVIDIA',   'content' => 'The deep learning and transformer training I received at Creatix directly helped me get into NVIDIA\'s AI research division. The LLM fine-tuning labs were exceptional.',   'rating' => 4.9, 'batch_year' => 2024, 'is_featured' => false, 'sort_order' => 5],
            ['name' => 'Aditya Kumar',    'role' => 'Security Engineer at Paytm','company' => 'Paytm',  'content' => 'The cybersecurity course with live cyber range practice was mind-blowing. Got CEH certified during the course itself. Placed at Paytm with 22 LPA package.',                  'rating' => 4.8, 'batch_year' => 2025, 'is_featured' => false, 'sort_order' => 6],
            ['name' => 'Meera Nair',      'role' => 'SDE-2 at Flipkart',      'company' => 'Flipkart', 'content' => 'Best tech education investment I ever made. The project-based learning approach and 24/7 doubt resolution made the difference. Got SDE-2 at Flipkart in my first job!',      'rating' => 5.0, 'batch_year' => 2025, 'is_featured' => false, 'sort_order' => 7],
        ];

        foreach ($testimonials as $data) {
            Testimonial::create(array_merge($data, ['is_active' => true]));
        }
    }

    private function seedFaqs(): void
    {
        Faq::truncate();

        $faqs = [
            ['question' => 'What is the duration of your courses?',      'answer' => 'Our courses range from 3 to 12 months depending on the program. Full-Stack and AI/ML are 6-month intensive programs, while DevOps/Cloud is 4 months. All programs include weekend batches and self-paced recorded sessions.', 'category' => 'course',     'sort_order' => 0],
            ['question' => 'Do you provide placement assistance?',        'answer' => 'Yes! We offer 100% placement assistance with a dedicated placement team. This includes resume building, mock interviews with industry professionals, LinkedIn optimization, and direct referrals to 180+ hiring partner companies including Google, Amazon, Microsoft, Flipkart, and more.', 'category' => 'placement',  'sort_order' => 1],
            ['question' => 'What are the prerequisites to join?',         'answer' => 'Most programs require basic computer knowledge. For AI/ML and Advanced courses, a basic understanding of programming (any language) is preferred. We also have foundation batches for complete beginners. Our counselors will guide you to the right program after an assessment.', 'category' => 'admission',  'sort_order' => 2],
            ['question' => 'Is EMI available for fees?',                  'answer' => 'Yes, we offer flexible EMI options through leading banks and fintech partners (0% interest EMI for 3-6 months with select banks). We also have income share agreements (ISA) where you pay only after getting placed. Contact our admissions team for details.', 'category' => 'fee',        'sort_order' => 3],
            ['question' => 'Are classes online or offline?',              'answer' => 'We offer all three modes — offline (at our campus), online (live interactive sessions), and hybrid (attend both as per convenience). You can switch modes within the same batch with prior notice. Recorded sessions are available for all modes.', 'category' => 'course',     'sort_order' => 4],
            ['question' => 'What certifications will I receive?',         'answer' => 'Upon successful completion, you receive: (1) Creatix Course Completion Certificate, (2) Industry-partnered certification (e.g., AWS Certified for Cloud, Google Professional for AI/ML), and (3) Project completion certificates for each capstone project. All certificates are verifiable online.', 'category' => 'general',    'sort_order' => 5],
            ['question' => 'How do I apply for admission?',               'answer' => 'Apply online via our website (fill the form above), visit our campus directly, or call/WhatsApp us. Admission involves a brief counseling session to assess your goals, followed by a simple aptitude check. No entrance exam required for most programs.', 'category' => 'admission',  'sort_order' => 6],
            ['question' => 'What is the average salary of placed students?','answer' => 'Our 2025 batch averaged 18-22 LPA CTC, with the highest package at 32.5 LPA. 78% of students received salary hikes of 100%+ compared to their previous jobs. Fresher packages start from 7-12 LPA at top tech companies.', 'category' => 'placement',  'sort_order' => 7],
        ];

        foreach ($faqs as $faq) {
            Faq::create(array_merge($faq, ['is_active' => true]));
        }
    }

    private function seedGallery(): void
    {
        GalleryImage::truncate();

        $images = [
            ['image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=800', 'caption' => 'Main Lecture Hall — State-of-the-art learning environment',         'category' => 'campus',     'sort_order' => 0],
            ['image_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=800', 'caption' => 'AI & ML Lab — GPU Cluster with 24/7 student access',               'category' => 'labs',       'sort_order' => 1],
            ['image_url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800', 'caption' => 'Annual Tech Summit 2025 — 2000+ attendees',                         'category' => 'events',     'sort_order' => 2],
            ['image_url' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=800', 'caption' => 'Placement Drive — Google hiring event on campus',                  'category' => 'placement',  'sort_order' => 3],
            ['image_url' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?q=80&w=800', 'caption' => 'Collaborative workspace — Open lab sessions',                         'category' => 'campus',     'sort_order' => 4],
            ['image_url' => 'https://images.unsplash.com/photo-1606761568499-6d2451b23c66?q=80&w=800', 'caption' => 'Convocation Ceremony 2025 — 500 graduates celebrated',              'category' => 'graduation', 'sort_order' => 5],
            ['image_url' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=800', 'caption' => 'Cybersecurity Lab — Live cyber range training sessions',             'category' => 'labs',       'sort_order' => 6],
            ['image_url' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=800', 'caption' => 'Industry Connect — Guest lecture by Amazon Principal Engineer',     'category' => 'events',     'sort_order' => 7],
        ];

        foreach ($images as $image) {
            GalleryImage::create(array_merge($image, ['is_active' => true]));
        }
    }

    private function seedSiteSettings(): void
    {
        $settings = [
            // Stats Group
            ['key' => 'total_students',   'value' => '15,000+',   'type' => 'text', 'group' => 'stats',   'label' => 'Total Students Trained',    'description' => 'Shown on homepage stats counter'],
            ['key' => 'placement_rate',   'value' => '98.4%',     'type' => 'text', 'group' => 'stats',   'label' => 'Placement Success Rate',    'description' => 'Percentage shown on homepage'],
            ['key' => 'hiring_partners',  'value' => '180+',      'type' => 'text', 'group' => 'stats',   'label' => 'Hiring Partner Companies',  'description' => 'Number of partner companies'],
            ['key' => 'highest_package',  'value' => '32.5 LPA',  'type' => 'text', 'group' => 'stats',   'label' => 'Highest CTC Package',       'description' => 'Highest placed student package'],
            ['key' => 'avg_ctc_hike',     'value' => '145%',      'type' => 'text', 'group' => 'stats',   'label' => 'Average CTC Hike',          'description' => 'Average salary hike for students'],
            ['key' => 'rating',           'value' => '4.95/5',    'type' => 'text', 'group' => 'stats',   'label' => 'Student Rating',            'description' => 'Overall student satisfaction rating'],
            ['key' => 'experience_years', 'value' => '10+',       'type' => 'text', 'group' => 'stats',   'label' => 'Years of Experience',       'description' => 'Years institute has been operating'],
            ['key' => 'total_courses',    'value' => '25+',       'type' => 'text', 'group' => 'stats',   'label' => 'Total Courses Offered',     'description' => 'Number of active programs'],

            // Contact Group
            ['key' => 'contact_email',    'value' => 'info@creatix-institute.com', 'type' => 'text', 'group' => 'contact', 'label' => 'Admissions Email',       'description' => 'Primary contact email'],
            ['key' => 'contact_phone',    'value' => '+91 88548 00811',        'type' => 'text', 'group' => 'contact', 'label' => 'Contact Phone',          'description' => 'Phone/WhatsApp number'],
            ['key' => 'contact_address',  'value' => 'Madhyam Marg, Mansarovar, Jaipur, Rajasthan 302020', 'type' => 'text', 'group' => 'contact', 'label' => 'Office Address', 'description' => 'Physical address shown on Contact page'],
            ['key' => 'whatsapp_number',  'value' => '+918854800811',          'type' => 'text', 'group' => 'contact', 'label' => 'WhatsApp Number',        'description' => 'For WhatsApp chat button (no spaces/dashes)'],

            // Social Group
            ['key' => 'linkedin_url',     'value' => 'https://linkedin.com/company/creatix-institute', 'type' => 'text', 'group' => 'social', 'label' => 'LinkedIn URL', 'description' => null],
            ['key' => 'youtube_url',      'value' => 'https://youtube.com/@creatix-institute',         'type' => 'text', 'group' => 'social', 'label' => 'YouTube URL',  'description' => null],
            ['key' => 'instagram_url',    'value' => 'https://instagram.com/creatix.institute',        'type' => 'text', 'group' => 'social', 'label' => 'Instagram URL','description' => null],
            ['key' => 'twitter_url',      'value' => 'https://twitter.com/creatix_inst',              'type' => 'text', 'group' => 'social', 'label' => 'Twitter/X URL','description' => null],

            // General
            ['key' => 'institute_name',   'value' => 'Creatix Institute of Advanced Technologies & Excellence', 'type' => 'text', 'group' => 'general', 'label' => 'Institute Name',    'description' => 'Full official name'],
            ['key' => 'tagline',          'value' => 'Leading Ed-Tech Academy in Jaipur',             'type' => 'text', 'group' => 'general', 'label' => 'Tagline / Motto',   'description' => 'Shown in header/footer'],

            // SEO
            ['key' => 'meta_title',       'value' => 'Creatix Institute | Leading Digital & Tech Academy in Jaipur', 'type' => 'text', 'group' => 'seo', 'label' => 'Default Meta Title',       'description' => 'SEO title for homepage'],
            ['key' => 'meta_description', 'value' => 'Creatix Institute Jaipur offers Digital Marketing, Full Stack, Video Editing, Graphic Design, and AI programs with 100% placement assurance.', 'type' => 'text', 'group' => 'seo', 'label' => 'Default Meta Description', 'description' => 'SEO description for homepage'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
