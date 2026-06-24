<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TimelineEvent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@islandsquareboats.mv',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        $services = [
            [
                'title_en' => 'Fiberglass Boat Construction',
                'slug' => 'fiberglass-boat-construction',
                'description_en' => 'Custom-built fiberglass boats engineered for fishing, passenger transport, diving, and tourism operations across the Maldives. Our hull designs prioritize stability, fuel efficiency, and durability in tropical marine conditions.',
                'icon' => 'bi-water',
                'image' => 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=800',
                'sort_order' => 1,
            ],
            [
                'title_en' => 'Wooden Boat Construction',
                'slug' => 'wooden-boat-construction',
                'description_en' => 'Traditional and modern wooden vessel construction using premium marine-grade timber. We blend time-honored Maldivian boat-building techniques with contemporary engineering for beautiful, seaworthy craft.',
                'icon' => 'bi-tree',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800',
                'sort_order' => 2,
            ],
            [
                'title_en' => 'Dive Boat Building',
                'slug' => 'dive-boat-building',
                'description_en' => 'Purpose-built dive vessels with custom layouts including tank racks, diver platforms, rinse stations, and shaded seating. Designed for dive centers and resort operations throughout the atolls.',
                'icon' => 'bi-mask',
                'image' => 'https://images.unsplash.com/photo-1583212292454-810fe8887179?w=800',
                'sort_order' => 3,
            ],
            [
                'title_en' => 'Passenger Boat Construction',
                'slug' => 'passenger-boat-construction',
                'description_en' => 'Safe and efficient passenger vessels for island-to-island transport. Built to meet capacity requirements with comfortable seating, weather protection, and reliable performance.',
                'icon' => 'bi-people',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800',
                'sort_order' => 4,
            ],
            [
                'title_en' => 'Fishing Vessel Construction',
                'slug' => 'fishing-vessel-construction',
                'description_en' => 'Commercial and small-scale fishing boats built for the demanding conditions of Maldivian waters. Features include optimized deck space, storage, and handling characteristics for pole-and-line and handline fishing.',
                'icon' => 'bi-tsunami',
                'image' => 'https://images.unsplash.com/photo-1505118380757-91f5f1372ec6?w=800',
                'sort_order' => 5,
            ],
            [
                'title_en' => 'Boat Repair & Maintenance',
                'slug' => 'boat-repair-maintenance',
                'description_en' => 'Comprehensive repair services including hull repairs, fiberglass patching, wooden structure restoration, painting, refitting, and preventive maintenance programs to extend vessel lifespan.',
                'icon' => 'bi-tools',
                'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800',
                'sort_order' => 6,
            ],
            [
                'title_en' => 'Marine Carpentry',
                'slug' => 'marine-carpentry',
                'description_en' => 'Custom woodwork and interior finishing for boats and vessels. From teak decking and cabinetry to traditional joinery, our marine carpenters deliver precision craftsmanship.',
                'icon' => 'bi-hammer',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800',
                'sort_order' => 7,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        $projects = [
            [
                'title_en' => 'Malé Dive Explorer 12m',
                'slug' => 'male-dive-explorer-12m',
                'description_en' => 'A 12-meter fiberglass dive boat built for a leading dive center in Malé. Features twin diver platforms, 20-tank storage, and a shaded upper deck for instructors.',
                'category' => 'dive',
                'image' => 'https://images.unsplash.com/photo-1583212292454-810fe8887179?w=800',
                'is_featured' => true,
                'specifications' => ['length' => '12m', 'beam' => '3.8m', 'capacity' => '20 divers', 'material' => 'Fiberglass'],
                'completed_at' => '2024-06-15',
            ],
            [
                'title_en' => 'Atoll Fisher 8m',
                'slug' => 'atoll-fisher-8m',
                'description_en' => 'Compact 8-meter fishing vessel designed for pole-and-line tuna fishing. Built with reinforced deck fittings and optimized storage for daily catch operations.',
                'category' => 'fishing',
                'image' => 'https://images.unsplash.com/photo-1505118380757-91f5f1372ec6?w=800',
                'is_featured' => true,
                'specifications' => ['length' => '8m', 'beam' => '2.5m', 'capacity' => '4 crew', 'material' => 'Fiberglass'],
                'completed_at' => '2024-03-20',
            ],
            [
                'title_en' => 'Island Hopper Passenger Ferry',
                'slug' => 'island-hopper-passenger-ferry',
                'description_en' => '15-meter passenger ferry connecting local islands. Comfortable seating for 30 passengers with weather canopy and safety equipment throughout.',
                'category' => 'passenger',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800',
                'is_featured' => true,
                'specifications' => ['length' => '15m', 'beam' => '4.2m', 'capacity' => '30 passengers', 'material' => 'Fiberglass'],
                'completed_at' => '2023-11-10',
            ],
            [
                'title_en' => 'Traditional Dhoni Restoration',
                'slug' => 'traditional-dhoni-restoration',
                'description_en' => 'Complete restoration of a traditional Maldivian wooden dhoni, preserving heritage craftsmanship while upgrading structural integrity and safety systems.',
                'category' => 'wooden',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800',
                'is_featured' => true,
                'before_image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800',
                'after_image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800',
                'specifications' => ['length' => '10m', 'material' => 'Teak & Mahogany', 'type' => 'Restoration'],
                'completed_at' => '2023-08-05',
            ],
            [
                'title_en' => 'Resort Leisure Cruiser',
                'slug' => 'resort-leisure-cruiser',
                'description_en' => 'Luxury leisure boat for a five-star resort, featuring teak interior fit-out, sun deck, and premium upholstery for guest excursions.',
                'category' => 'fiberglass',
                'image' => 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=800',
                'is_featured' => true,
                'specifications' => ['length' => '11m', 'beam' => '3.5m', 'capacity' => '12 guests', 'material' => 'Fiberglass'],
                'completed_at' => '2024-01-18',
            ],
            [
                'title_en' => 'Workshop Hull Fabrication',
                'slug' => 'workshop-hull-fabrication',
                'description_en' => 'Large-scale fiberglass hull mold fabrication project demonstrating our in-house composite manufacturing capabilities.',
                'category' => 'workshop',
                'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800',
                'is_featured' => false,
                'specifications' => ['type' => 'Hull Mold', 'material' => 'Fiberglass Composite'],
                'completed_at' => '2024-05-01',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }

        $timeline = [
            ['title_en' => 'Company Founded', 'year' => '2010', 'description_en' => 'Island Square Boat Builders was established in Malé with a vision to deliver world-class boat construction for the Maldives maritime industry.', 'sort_order' => 1, 'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600'],
            ['title_en' => 'First Boat Delivered', 'year' => '2011', 'description_en' => 'Completed and delivered our first custom fiberglass fishing vessel to a local fishing cooperative.', 'sort_order' => 2, 'image' => 'https://images.unsplash.com/photo-1505118380757-91f5f1372ec6?w=600'],
            ['title_en' => 'Major Resort Contract', 'year' => '2015', 'description_en' => 'Secured a major contract building dive boats and leisure craft for leading resort groups across the atolls.', 'sort_order' => 3, 'image' => 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=600'],
            ['title_en' => 'Workshop Expansion', 'year' => '2018', 'description_en' => 'Expanded our shipyard facilities with a new covered fabrication hall, increasing production capacity by 200%.', 'sort_order' => 4, 'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600'],
            ['title_en' => '50th Vessel Milestone', 'year' => '2023', 'description_en' => 'Celebrated the delivery of our 50th vessel, cementing our reputation as a leading Maldivian boat builder.', 'sort_order' => 5, 'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600'],
        ];

        foreach ($timeline as $event) {
            TimelineEvent::create($event);
        }

        $testimonials = [
            ['name_en' => 'Ahmed Rasheed', 'company' => 'Blue Ocean Dive Center', 'content_en' => 'Island Square built our entire fleet of dive boats. The quality of construction and attention to detail exceeded our expectations. Their team understood exactly what we needed for daily dive operations.', 'rating' => 5, 'sort_order' => 1],
            ['name_en' => 'Mariyam Hassan', 'company' => 'Atoll Transport Services', 'content_en' => 'We have purchased three passenger ferries from Island Square. Each vessel has been reliable, comfortable, and delivered on schedule. Their after-sales support is outstanding.', 'rating' => 5, 'sort_order' => 2],
            ['name_en' => 'Ibrahim Waheed', 'company' => 'Sunset Resort Maldives', 'content_en' => 'The leisure cruiser they built for our resort guests is absolutely stunning. Beautiful teak interior and smooth handling. Our guests love the sunset cruise experience.', 'rating' => 5, 'sort_order' => 3],
            ['name_en' => 'Mohamed Ali', 'company' => 'North Atoll Fishing Cooperative', 'content_en' => 'Professional team, fair pricing, and boats built to last in our harsh fishing conditions. We recommend Island Square to any operator in the Maldives.', 'rating' => 5, 'sort_order' => 4],
        ];

        foreach ($testimonials as $t) {
            Testimonial::create($t);
        }

        TeamMember::create(['name_en' => 'Hussain Ibrahim', 'role_en' => 'Managing Director', 'bio_en' => '25+ years in marine engineering and shipyard management across the Indian Ocean region.', 'sort_order' => 1]);
        TeamMember::create(['name_en' => 'Aishath Mohamed', 'role_en' => 'Chief Naval Architect', 'bio_en' => 'Specialist in fiberglass hull design and structural engineering for tropical marine environments.', 'sort_order' => 2]);
        TeamMember::create(['name_en' => 'Ali Shakir', 'role_en' => 'Master Shipwright', 'bio_en' => 'Third-generation boat builder with expertise in traditional Maldivian wooden vessel construction.', 'sort_order' => 3]);
        TeamMember::create(['name_en' => 'Fathimath Naeem', 'role_en' => 'Project Manager', 'bio_en' => 'Ensures every build meets milestones, quality standards, and client specifications on time.', 'sort_order' => 4]);

        BlogPost::create([
            'title_en' => 'New Dive Boat Fleet Delivered to South Ari Atoll',
            'slug' => 'new-dive-boat-fleet-delivered',
            'excerpt_en' => 'We are proud to announce the delivery of three custom dive boats to a premier dive operation in South Ari Atoll.',
            'content_en' => '<p>Island Square Boat Builders has successfully delivered a fleet of three 12-meter dive boats to one of the Maldives leading dive centers. Each vessel features custom diver platforms, tank storage, and instructor stations designed for daily multi-dive operations.</p><p>The project was completed ahead of schedule and included comprehensive sea trials across the atoll. We wish our client smooth sailing and safe diving!</p>',
            'category' => 'New Boat Deliveries',
            'image' => 'https://images.unsplash.com/photo-1583212292454-810fe8887179?w=800',
            'is_published' => true,
            'published_at' => now()->subDays(5),
        ]);

        BlogPost::create([
            'title_en' => 'Workshop Expansion Complete',
            'slug' => 'workshop-expansion-complete',
            'excerpt_en' => 'Our new covered fabrication hall is now operational, doubling our production capacity.',
            'content_en' => '<p>After six months of construction, our expanded workshop facility is fully operational. The new covered hall allows year-round fiberglass layup regardless of weather conditions, significantly improving our production timeline.</p>',
            'category' => 'Workshop Updates',
            'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800',
            'is_published' => true,
            'published_at' => now()->subDays(15),
        ]);

        BlogPost::create([
            'title_en' => 'Boat Launch Ceremony — Island Hopper Ferry',
            'slug' => 'boat-launch-ceremony-island-hopper',
            'excerpt_en' => 'Celebrating the launch of our latest passenger ferry connecting local islands.',
            'content_en' => '<p>Family, friends, and clients gathered at our shipyard for the traditional boat launch ceremony of the Island Hopper, a 15-meter passenger ferry that will serve inter-island routes in Kaafu Atoll.</p>',
            'category' => 'Boat Launch Ceremonies',
            'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800',
            'is_published' => true,
            'published_at' => now()->subDays(30),
        ]);
    }
}
