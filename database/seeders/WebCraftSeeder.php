<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class WebCraftSeeder extends Seeder
{
    public function run(): void
    {
        // Services
        $services = [
            [
                'name' => 'Web Design & Development',
                'description' => 'Custom websites that combine stunning visuals with flawless functionality. From single-page sites to complex web applications, we build digital experiences that convert.',
                'details' => 'Every project starts with understanding your business goals. We design in the browser, iterate fast, and deliver pixel-perfect responsive sites built on modern frameworks. No templates, no shortcuts — just craft.',
                'icon' => 'globe',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80',
                'price_range' => 'From $3,000',
                'features' => ['Custom Design', 'Mobile-First', 'SEO Optimized', 'CMS Integration', 'Performance Tuning', 'Analytics Setup'],
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'E-Commerce Solutions',
                'description' => 'Online stores that sell. We build high-converting e-commerce experiences with seamless checkout flows, inventory management, and payment processing.',
                'details' => 'Whether you\'re launching your first product or scaling to thousands of SKUs, we build stores that handle growth. Custom product pages, smart search, automated email flows, and real-time analytics.',
                'icon' => 'cart',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&q=80',
                'price_range' => 'From $5,000',
                'features' => ['Custom Storefronts', 'Payment Integration', 'Inventory Management', 'Order Automation', 'Customer Portals', 'Shipping Integration'],
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Brand Identity',
                'description' => 'Logos, color systems, typography, and brand guidelines that give your business a distinctive, memorable presence across every touchpoint.',
                'details' => 'We don\'t just make logos — we build brand systems. From the color of your buttons to the voice of your copy, every element works together to tell your story consistently.',
                'icon' => 'palette',
                'image' => 'https://images.unsplash.com/photo-1558655146-9f40138edfeb?w=800&q=80',
                'price_range' => 'From $2,000',
                'features' => ['Logo Design', 'Color Systems', 'Typography Selection', 'Brand Guidelines', 'Social Media Kit', 'Stationery Design'],
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'UI/UX Design',
                'description' => 'User interfaces that feel intuitive from the first click. Research-driven design that reduces friction and increases engagement.',
                'details' => 'We prototype, test, and iterate. Every interaction is considered — from micro-animations to error states. The result: interfaces that users actually enjoy using.',
                'icon' => 'cursor',
                'image' => 'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?w=800&q=80',
                'price_range' => 'From $2,500',
                'features' => ['User Research', 'Wireframing', 'Prototyping', 'Usability Testing', 'Design Systems', 'Interaction Design'],
                'featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Web Applications',
                'description' => 'Custom SaaS platforms, dashboards, and internal tools built with modern tech stacks. Scalable architecture from day one.',
                'details' => 'From MVPs to enterprise platforms, we architect and build web applications that scale. Real-time features, robust APIs, automated testing, and deployment pipelines that let you ship with confidence.',
                'icon' => 'code',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
                'price_range' => 'From $8,000',
                'features' => ['Custom Architecture', 'API Development', 'Real-time Features', 'Admin Dashboards', 'Automated Testing', 'CI/CD Pipeline'],
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'SEO & Digital Strategy',
                'description' => 'Data-driven strategies that put you in front of the right audience. Technical SEO, content strategy, and performance optimization.',
                'details' => 'We audit, plan, and execute. From technical site health to content calendars, we build organic growth engines that compound over time. No black-hat tricks — just solid fundamentals.',
                'icon' => 'chart',
                'image' => 'https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?w=800&q=80',
                'price_range' => 'From $1,500/mo',
                'features' => ['Technical Audit', 'Keyword Research', 'Content Strategy', 'Link Building', 'Performance Reports', 'Competitor Analysis'],
                'featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }

        // Team Members
        $team = [
            [
                'name' => 'Alex Morgan',
                'role' => 'Founder & Creative Director',
                'bio' => 'With 15 years shaping digital experiences for brands from startups to Fortune 500s, Alex leads the creative vision at WebCraft. Obsessed with the intersection of aesthetics and performance.',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80',
                'skills' => ['Creative Direction', 'Brand Strategy', 'UX Architecture', 'Team Leadership'],
                'social_links' => ['twitter' => '#', 'linkedin' => '#', 'dribbble' => '#'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Sarah Kim',
                'role' => 'Lead Developer',
                'bio' => 'Full-stack engineer who believes great code is invisible — users only see the magic. Sarah architects our most complex builds and keeps the team shipping clean, tested code.',
                'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&q=80',
                'skills' => ['Laravel', 'React', 'Node.js', 'AWS', 'Database Design'],
                'social_links' => ['twitter' => '#', 'github' => '#', 'linkedin' => '#'],
                'sort_order' => 2,
            ],
            [
                'name' => 'Marcus Chen',
                'role' => 'Senior UI/UX Designer',
                'bio' => 'Former agency designer turned product thinker. Marcus brings research rigor to every pixel, crafting interfaces that feel effortless but are deeply considered.',
                'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&q=80',
                'skills' => ['Figma', 'Prototyping', 'User Research', 'Design Systems', 'Motion Design'],
                'social_links' => ['dribbble' => '#', 'behance' => '#', 'linkedin' => '#'],
                'sort_order' => 3,
            ],
            [
                'name' => 'Elena Vasquez',
                'role' => 'Project Manager',
                'bio' => 'The organizational force that keeps projects on track and clients in the loop. Elena speaks both developer and stakeholder fluently, ensuring nothing falls through the cracks.',
                'photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&q=80',
                'skills' => ['Agile', 'Client Relations', 'Resource Planning', 'Quality Assurance'],
                'social_links' => ['linkedin' => '#'],
                'sort_order' => 4,
            ],
        ];

        foreach ($team as $t) {
            TeamMember::create($t);
        }

        // Portfolio Projects
        $projects = [
            [
                'title' => 'Meridian Finance',
                'client_name' => 'Meridian Capital Group',
                'category' => 'web-design',
                'description' => 'A complete digital overhaul for a leading financial advisory firm. The new platform combines authority with accessibility, featuring real-time market data integration and a client portal.',
                'challenge' => 'Meridian needed to modernize their online presence while maintaining the trust and credibility expected in financial services. Their old site was template-based and didn\'t reflect their market position.',
                'solution' => 'We designed a sophisticated dark-mode interface with subtle animations, integrated live market feeds, and built a secure client portal with document management and portfolio tracking.',
                'results' => '340% increase in organic traffic. 28% increase in qualified leads. Average session duration up 4.2 minutes.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80',
                'technologies' => ['Laravel', 'Vue.js', 'Tailwind CSS', 'WebSockets', 'PostgreSQL'],
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Bloom & Wild',
                'client_name' => 'Bloom & Wild Florists',
                'category' => 'e-commerce',
                'description' => 'A premium e-commerce experience for an artisan florist expanding from local deliveries to nationwide shipping. Every detail designed to convey the care that goes into each arrangement.',
                'challenge' => 'The client needed an online store that captured the beauty and craftsmanship of their arrangements while handling complex delivery logistics including same-day options and subscription services.',
                'solution' => 'Custom product photography integration, an arrangement builder that lets customers customize bouquets, subscription management with flexible scheduling, and a delivery system with real-time tracking.',
                'results' => 'Online revenue grew 520% in the first year. Subscription retention rate of 89%. 4.9/5 average customer satisfaction.',
                'image' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=1200&q=80',
                'technologies' => ['Shopify', 'React', 'Node.js', 'Stripe', 'Google Maps API'],
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Atlas Architecture',
                'client_name' => 'Atlas Architecture Studio',
                'category' => 'branding',
                'description' => 'Complete brand identity and portfolio website for an award-winning architecture studio. Minimal, purposeful design that lets the work speak for itself.',
                'challenge' => 'Atlas needed a brand that felt as considered as their buildings — modern but timeless, bold but restrained. The website needed to showcase large-format photography without sacrificing load times.',
                'solution' => 'A typographic identity built around custom letterforms, paired with a portfolio site using progressive image loading, immersive project galleries, and a subtle scroll-driven narrative for each case study.',
                'results' => 'Won an Awwwards Site of the Day. 67% increase in RFP submissions. Featured in Dezeen and ArchDaily.',
                'image' => 'https://images.unsplash.com/photo-1486718448742-163732cd1544?w=1200&q=80',
                'technologies' => ['Next.js', 'GSAP', 'Sanity CMS', 'Cloudinary', 'Vercel'],
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'PulsePoint Health',
                'client_name' => 'PulsePoint Technologies',
                'category' => 'web-app',
                'description' => 'A patient engagement platform that connects healthcare providers with patients through secure messaging, appointment scheduling, and health tracking dashboards.',
                'challenge' => 'Healthcare software is notorious for poor UX. PulsePoint needed a HIPAA-compliant platform that doctors would actually want to use and patients could navigate without a manual.',
                'solution' => 'Clean, focused interfaces with progressive disclosure — complex features available when needed, invisible when not. Real-time chat, video consultations, and automated reminders all wrapped in medical-grade security.',
                'results' => '92% patient adoption rate. Reduced no-show appointments by 45%. NPS score of 78.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1200&q=80',
                'technologies' => ['Laravel', 'React', 'WebRTC', 'Redis', 'AWS', 'Twilio'],
                'featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Nomad Coffee Co.',
                'client_name' => 'Nomad Coffee Roasters',
                'category' => 'e-commerce',
                'description' => 'An online coffee subscription service with a focus on single-origin beans and the stories behind them. From origin to cup, every detail is part of the experience.',
                'challenge' => 'Nomad wanted their online presence to feel as craft-forward as their roasting process. Standard e-commerce templates couldn\'t capture the narrative they wanted to tell about each origin.',
                'solution' => 'Custom product pages that tell the story of each bean\'s journey, a flavor profile quiz that matches customers to their perfect roast, and a subscription system with flexible delivery and grind options.',
                'results' => 'Subscription sign-ups increased 280%. Average order value up 35%. Cart abandonment dropped to 22%.',
                'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200&q=80',
                'technologies' => ['WooCommerce', 'WordPress', 'Alpine.js', 'Stripe', 'Mailchimp'],
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'Vanguard Legal',
                'client_name' => 'Vanguard Law Partners',
                'category' => 'web-design',
                'description' => 'A modern, approachable website for a boutique law firm specializing in technology and startup law. Breaking the stuffy law firm mold.',
                'challenge' => 'Law firm websites are either intimidating or forgettable. Vanguard needed to signal expertise while feeling approachable to startup founders who\'ve never worked with a lawyer.',
                'solution' => 'Warm, human photography. Plain-English service descriptions. A knowledge base with practical legal guides for founders. Online consultation booking that removes the phone call barrier.',
                'results' => 'Consultation bookings up 185%. Knowledge base articles rank for 2,400+ keywords. Client acquisition cost down 60%.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1200&q=80',
                'technologies' => ['Laravel', 'Livewire', 'Tailwind CSS', 'Calendly API', 'Algolia'],
                'featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($projects as $p) {
            Project::create($p);
        }

        // Testimonials
        $testimonials = [
            [
                'project_id' => 1,
                'client_name' => 'David Park',
                'client_title' => 'CEO',
                'client_company' => 'Meridian Capital Group',
                'content' => 'WebCraft didn\'t just build us a website — they built us a competitive advantage. Our online presence now matches the level of service we provide. The client portal alone has transformed how we work with clients.',
                'rating' => 5,
                'featured' => true,
            ],
            [
                'project_id' => 2,
                'client_name' => 'Lily Chen',
                'client_title' => 'Founder',
                'client_company' => 'Bloom & Wild Florists',
                'content' => 'They understood our brand better than we did. The online store they built captures exactly what makes our arrangements special. Sales went through the roof and customers constantly compliment the experience.',
                'rating' => 5,
                'featured' => true,
            ],
            [
                'project_id' => 3,
                'client_name' => 'James Wright',
                'client_title' => 'Principal',
                'client_company' => 'Atlas Architecture Studio',
                'content' => 'Minimal, powerful, and exactly right. They treated our portfolio the way we treat our buildings — with precision and purpose. The Awwwards recognition was icing on the cake.',
                'rating' => 5,
                'featured' => true,
            ],
            [
                'project_id' => 4,
                'client_name' => 'Dr. Priya Sharma',
                'client_title' => 'CTO',
                'client_company' => 'PulsePoint Technologies',
                'content' => 'Building healthcare software is notoriously difficult. WebCraft navigated the complexity with ease and delivered something our doctors actually want to use. That\'s the highest compliment in health tech.',
                'rating' => 5,
                'featured' => true,
            ],
            [
                'project_id' => 5,
                'client_name' => 'Marco Rossi',
                'client_title' => 'Co-Founder',
                'client_company' => 'Nomad Coffee Roasters',
                'content' => 'Our story is everything to us, and WebCraft told it beautifully online. The flavor quiz was a genius addition — it\'s become our most shared feature and drives massive subscription growth.',
                'rating' => 5,
                'featured' => false,
            ],
            [
                'project_id' => 6,
                'client_name' => 'Rachel Torres',
                'client_title' => 'Managing Partner',
                'client_company' => 'Vanguard Law Partners',
                'content' => 'We were skeptical about redesigning our site, but the results speak for themselves. WebCraft made law feel accessible without dumbing it down. Our consultation bookings nearly tripled.',
                'rating' => 5,
                'featured' => false,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::create($t);
        }
    }
}
