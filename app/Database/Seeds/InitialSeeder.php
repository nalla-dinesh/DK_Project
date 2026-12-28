<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // 1. Default Admin (admin@shhimmersip.com / Admin@1234)
        if ($this->db->table('admins')->countAllResults() === 0) {
            $this->db->table('admins')->insert([
                'name'          => 'Site Administrator',
                'email'         => 'admin@shhimmersip.com',
                'password_hash' => '$2y$10$0GPF/lP3OLdbqJEuphTVZutjSL5KhwzMSBRgppaDz3imzkskNqwwq',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }

        // 2. Site Settings
        if ($this->db->table('site_settings')->countAllResults() === 0) {
            $this->db->table('site_settings')->insert([
                'site_name'          => 'SHHIMMERSIP AQUA',
                'tagline'            => 'Love For Purity',
                'company_name'       => 'Vishwapream Foods pvt ltd',
                'description'        => 'Delivering pure, safe, and hygienically packaged drinking water with added minerals for everyday hydration across homes, offices, hospitality, and events.',
                'logo'               => 'logo.png',
                'favicon'            => 'favicon.png',
                'phone'              => '+91 80558 07523',
                'email'              => 'vishwapream123@gmail.com',
                'fssai_no'           => '11525999000483',
                'whatsapp_number'    => '918055807523',
                'whatsapp_message'   => 'Hello SHHIMMERSIP AQUA! I would like to enquire about packaged drinking water supply.',
                'whatsapp_home_only' => 0,
                'facebook_url'       => '',
                'instagram_url'      => '',
                'youtube_url'        => '',
                'linkedin_url'       => '',
                'twitter_url'        => '',
                'updated_at'         => $now,
            ]);
        }

        // 3. Branches (Multiple Locations)
        if ($this->db->table('branches')->countAllResults() === 0) {
            $this->db->table('branches')->insertBatch([
                [
                    'title'         => 'Head Office — Latur',
                    'label_badge'   => 'Head Office',
                    'address'       => 'Vishwapream Building, Uttam Nagar / Soni Colony, Latur',
                    'city'          => 'Latur',
                    'state'         => 'Maharashtra',
                    'pincode'       => '413512',
                    'phone'         => '+91 80558 07523',
                    'email'         => 'vishwapream123@gmail.com',
                    'map_embed_url' => '',
                    'map_query'     => 'Latur Maharashtra 413512',
                    'is_primary'    => 1,
                    'sort_order'    => 1,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'title'         => 'Manufacturing Plant — Nilanga',
                    'label_badge'   => 'Plant',
                    'address'       => 'Chincholi Road, At Panchincholi, Tq. Nilanga, Dist. Latur',
                    'city'          => 'Nilanga, Latur',
                    'state'         => 'Maharashtra',
                    'pincode'       => '413521',
                    'phone'         => '+91 80558 87523',
                    'email'         => 'vishwapream123@gmail.com',
                    'map_embed_url' => '',
                    'map_query'     => 'Panchincholi Nilanga Latur Maharashtra 413521',
                    'is_primary'    => 0,
                    'sort_order'    => 2,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'title'         => 'Regional Distribution Desk — Pune',
                    'label_badge'   => 'Branch',
                    'address'       => '123 Pure Water Road, Pune (update from Admin Settings)',
                    'city'          => 'Pune',
                    'state'         => 'Maharashtra',
                    'pincode'       => '411001',
                    'phone'         => '+91 80558 07523',
                    'email'         => 'vishwapream123@gmail.com',
                    'map_embed_url' => '',
                    'map_query'     => 'Pune Maharashtra 411001',
                    'is_primary'    => 0,
                    'sort_order'    => 3,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ]);
        }

        // 4. About Us
        if ($this->db->table('about_us')->countAllResults() === 0) {
            $this->db->table('about_us')->insert([
                'page_title'    => 'About Us',
                'banner_image'  => 'banner.jpg',
                'heading'       => 'Delivering Pure & Safe Drinking Water',
                'description'   => "SHHIMMERSIP AQUA, crafted by Vishwapream Foods pvt ltd, is committed to providing clean, safe, and hygienically packaged drinking water enriched with balanced added minerals.\n\nEvery bottle goes through multi-stage purification including micro-filtration, reverse osmosis, mineral balancing, UV treatment, and ozonisation inside a modern, automated bottling facility with minimal human contact.\n\nFrom compact 300 ml event bottles to convenient travel packs, everyday family 1-litre bottles, sharing 2-litre packs, and 20-litre jars for home and bulk use, our promise stays unchanged: Love For Purity in every single drop.",
                'feature_image' => 'facility.jpg',
                'mission'       => 'To deliver safe, refreshing, and hygienically packaged drinking water with consistent quality, balanced minerals, and dependable service to every customer.',
                'vision'        => 'To become a trusted, responsible hydration brand recognized for manufacturing hygiene, transparency, and community wellness across Maharashtra and beyond.',
                'values_title'  => 'Quality | Hygiene | Trust | Responsibility',
                'values_text'   => 'Strict batch-wise laboratory testing, food-grade recyclable PET packaging, automated touch-free filling, and honest service for distributors, retailers, and families.',
                'updated_at'    => $now,
            ]);
        }

        // 5. Home Page Sliders
        if ($this->db->table('sliders')->countAllResults() === 0) {
            $this->db->table('sliders')->insertBatch([
                [
                    'image'       => 'slide-1.jpg',
                    'eyebrow'     => 'Vishwapream Foods pvt ltd',
                    'title'       => 'Pure. Fresh. Trusted Drinking Water.',
                    'subtitle'    => 'Hygienically packaged drinking water with added minerals for everyday hydration — Love For Purity.',
                    'theme'       => 'light',
                    'show_badges' => 1,
                    'btn1_text'   => 'Explore Products',
                    'btn1_link'   => '/products',
                    'btn2_text'   => 'Contact Us',
                    'btn2_link'   => '/contact',
                    'sort_order'  => 1,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'image'       => 'slide-2.jpg',
                    'eyebrow'     => 'Balanced Minerals · UV & Ozonised',
                    'title'       => 'Every Drop Tested For Purity.',
                    'subtitle'    => 'Available in convenient pack sizes for travel, offices, hospitality, celebrations, family homes, and bulk supply.',
                    'theme'       => 'light',
                    'show_badges' => 0,
                    'btn1_text'   => 'Our Quality Process',
                    'btn1_link'   => '/quality',
                    'btn2_text'   => 'View 1 L Bottle',
                    'btn2_link'   => '/products/1l-water-bottle',
                    'sort_order'  => 2,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'image'       => 'slide-3.jpg',
                    'eyebrow'     => 'Modern Automated Bottling',
                    'title'       => 'Sealed With Hygiene & Care.',
                    'subtitle'    => 'High-speed rinsing, filling, and tamper-evident capping designed to protect freshness from plant to palm.',
                    'theme'       => 'dark',
                    'show_badges' => 0,
                    'btn1_text'   => 'About Our Facility',
                    'btn1_link'   => '/about',
                    'btn2_text'   => 'Photo Gallery',
                    'btn2_link'   => '/gallery/images',
                    'sort_order'  => 3,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ]);
        }

        // 6. Gallery Images
        if ($this->db->table('gallery_images')->countAllResults() === 0) {
            $this->db->table('gallery_images')->insertBatch([
                ['title' => 'SHHIMMERSIP AQUA 1 L Bottle', 'category' => 'products', 'image' => 'bottle-1l.jpg', 'sort_order' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'SHHIMMERSIP AQUA 500 ml Bottle', 'category' => 'products', 'image' => 'bottle-500ml.jpg', 'sort_order' => 2, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'SHHIMMERSIP AQUA 300 ml Bottle', 'category' => 'products', 'image' => 'bottle-300ml.jpg', 'sort_order' => 3, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'SHHIMMERSIP AQUA 20 L Jar', 'category' => 'products', 'image' => 'jar-20l.jpg', 'sort_order' => 4, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'Full Pack-Size Lineup', 'category' => 'products', 'image' => 'products-lineup.jpg', 'sort_order' => 5, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'Automated Bottling Conveyor', 'category' => 'manufacturing', 'image' => 'bottling-line.jpg', 'sort_order' => 6, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'Stainless Steel Purification Tanks', 'category' => 'manufacturing', 'image' => 'gallery-tanks.jpg', 'sort_order' => 7, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'Water Quality Testing Lab', 'category' => 'lab', 'image' => 'quality-lab.jpg', 'sort_order' => 8, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'In-House Lab Analysis & TDS Check', 'category' => 'lab', 'image' => 'gallery-lab-tech.jpg', 'sort_order' => 9, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'Shrink-Wrapped Dispatch Cartons', 'category' => 'facility', 'image' => 'gallery-cartons.jpg', 'sort_order' => 10, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['title' => 'Distribution Fleet & Delivery Truck', 'category' => 'events', 'image' => 'gallery-truck.jpg', 'sort_order' => 11, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 7. Gallery Videos (YouTube Embeds — replace sample ID M7lc1UVf-VE from Admin Panel)
        if ($this->db->table('gallery_videos')->countAllResults() === 0) {
            $this->db->table('gallery_videos')->insertBatch([
                [
                    'title'       => 'Inside Our Automated Bottling Process',
                    'description' => 'Sample YouTube embed — update with your official SHHIMMERSIP AQUA plant tour video URL from Admin → Video Gallery.',
                    'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                    'youtube_id'  => 'M7lc1UVf-VE',
                    'thumbnail'   => 'vid-manufacturing.jpg',
                    'duration'    => '02:15',
                    'sort_order'  => 1,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => 'Multi-Stage Purification & Quality Lab',
                    'description' => 'Discover how every batch is treated with RO, UV, ozonisation, and balanced minerals for safe drinking water.',
                    'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                    'youtube_id'  => 'M7lc1UVf-VE',
                    'thumbnail'   => 'vid-quality.jpg',
                    'duration'    => '01:48',
                    'sort_order'  => 2,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => 'SHHIMMERSIP AQUA Pack Sizes Overview',
                    'description' => 'From compact 300 ml event bottles to 20 L jars — find the right hydration pack for your need.',
                    'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                    'youtube_id'  => 'M7lc1UVf-VE',
                    'thumbnail'   => 'vid-products.jpg',
                    'duration'    => '01:22',
                    'sort_order'  => 3,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ]);
        }

        // 8. Products + 9. Product Images + 10. Product Videos
        if ($this->db->table('products')->countAllResults() === 0) {
            $products = [
                [
                    'name'          => '300 ml Water Bottle',
                    'slug'          => '300ml-water-bottle',
                    'pack_size'     => '300 ml',
                    'badge_label'   => 'Events & Hospitality',
                    'short_tagline' => 'Compact single-serve bottle ideal for weddings, conferences, and hospitality.',
                    'description'   => "Designed for zero-wastage serving at events, corporate boardrooms, weddings, and hospitality counters.\n\nEach compact bottle contains hygienically packaged drinking water with added minerals, UV treated and ozonised, sealed with a tamper-evident blue cap — the perfect small-pack choice for guest servings.",
                    'shelf_life'    => 'Best before 6 months from manufacture',
                    'bottle_type'   => 'Food-grade 100% recyclable PET',
                    'purification'  => 'RO + UV Treated + Ozonised',
                    'ingredients'   => 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
                    'best_for'      => 'Weddings, Conferences, Corporate Meetings, Hospitality',
                    'case_pack'     => '24 / 48 Bottles per case (confirm)',
                    'mrp'           => 'Rs. 8 (confirm)',
                    'recycle_note'  => 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
                    'sodium_mg'     => '0.2 – 0.3 mg',
                    'potassium_mg'  => '0.1 mg',
                    'magnesium_mg'  => '0.5 – 0.6 mg',
                    'calcium_mg'    => '1.2 – 1.5 mg',
                    'cover_image'   => 'bottle-300ml.jpg',
                    'bottle_scale'  => 'bottle-scale-sm',
                    'pdf_file'      => 'brochure-300ml.pdf',
                    'pdf_title'     => '300 ml Product Specification Sheet (PDF)',
                    'is_featured'   => 1,
                    'sort_order'    => 1,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'name'          => '500 ml Water Bottle',
                    'slug'          => '500ml-water-bottle',
                    'pack_size'     => '500 ml',
                    'badge_label'   => 'On-The-Go',
                    'short_tagline' => 'Handy hydration companion for travel, commute, workouts, and retail.',
                    'description'   => "Balanced portability meets crisp, refreshing taste. The SHHIMMERSIP AQUA 500 ml bottle fits easily into backpacks, car cup holders, and office desks.\n\nProcessed through our multi-stage RO, UV, and ozonisation line with carefully added minerals for clean everyday refreshment.",
                    'shelf_life'    => 'Best before 6 months from manufacture',
                    'bottle_type'   => 'Food-grade 100% recyclable PET',
                    'purification'  => 'RO + UV Treated + Ozonised',
                    'ingredients'   => 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
                    'best_for'      => 'Daily Travel, Commuters, Gyms, Retail Stores, Offices',
                    'case_pack'     => '24 Bottles per case',
                    'mrp'           => 'Rs. 12 (confirm)',
                    'recycle_note'  => 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
                    'sodium_mg'     => '0.2 – 0.3 mg',
                    'potassium_mg'  => '0.1 mg',
                    'magnesium_mg'  => '0.5 – 0.6 mg',
                    'calcium_mg'    => '1.2 – 1.5 mg',
                    'cover_image'   => 'bottle-500ml.jpg',
                    'bottle_scale'  => 'bottle-scale-md',
                    'pdf_file'      => 'brochure-500ml.pdf',
                    'pdf_title'     => '500 ml Product Specification Sheet (PDF)',
                    'is_featured'   => 1,
                    'sort_order'    => 2,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'name'          => '1 L Water Bottle',
                    'slug'          => '1l-water-bottle',
                    'pack_size'     => '1 Litre',
                    'badge_label'   => 'Most Popular',
                    'short_tagline' => 'Our flagship everyday pack for families, dining, travel, and workplaces.',
                    'description'   => "SHHIMMERSIP AQUA 1 Litre is our bestselling pack size, trusted by families, restaurants, hotels, offices, and long-distance travellers.\n\nWith our signature ergonomic fluted grip, deep sapphire-blue branding, and UV-treated, ozonised mineral water, every bottle delivers consistent purity and great taste.",
                    'shelf_life'    => 'Best before 6 months from manufacture',
                    'bottle_type'   => 'Food-grade 100% recyclable PET',
                    'purification'  => 'RO + UV Treated + Ozonised',
                    'ingredients'   => 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
                    'best_for'      => 'Homes, Restaurants, Hotels, Travel, Wholesale & Retail',
                    'case_pack'     => '12 Bottles per case',
                    'mrp'           => 'Rs. 20 (confirm)',
                    'recycle_note'  => 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
                    'sodium_mg'     => '0.2 – 0.3 mg',
                    'potassium_mg'  => '0.1 mg',
                    'magnesium_mg'  => '0.5 – 0.6 mg',
                    'calcium_mg'    => '1.2 – 1.5 mg',
                    'cover_image'   => 'bottle-1l.jpg',
                    'bottle_scale'  => 'bottle-scale-lg',
                    'pdf_file'      => 'brochure-1l.pdf',
                    'pdf_title'     => '1 L Product Specification Sheet (PDF)',
                    'is_featured'   => 1,
                    'sort_order'    => 3,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'name'          => '2 L Water Bottle',
                    'slug'          => '2l-water-bottle',
                    'pack_size'     => '2 Litre',
                    'badge_label'   => 'Family & Sharing',
                    'short_tagline' => 'Generous sharing pack for family dining, road trips, and small gatherings.',
                    'description'   => "Ideal for family meals, highway road trips, clinics, and shared workspaces. The 2 Litre pack reduces single-bottle usage while providing the same crisp, mineral-balanced SHHIMMERSIP AQUA quality.",
                    'shelf_life'    => 'Best before 6 months from manufacture',
                    'bottle_type'   => 'Food-grade 100% recyclable PET',
                    'purification'  => 'RO + UV Treated + Ozonised',
                    'ingredients'   => 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
                    'best_for'      => 'Family Dining, Road Trips, Small Gatherings, Clinics',
                    'case_pack'     => '9 Bottles per case (confirm)',
                    'mrp'           => 'Rs. 35 (confirm)',
                    'recycle_note'  => 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.',
                    'sodium_mg'     => '0.2 – 0.3 mg',
                    'potassium_mg'  => '0.1 mg',
                    'magnesium_mg'  => '0.5 – 0.6 mg',
                    'calcium_mg'    => '1.2 – 1.5 mg',
                    'cover_image'   => 'bottle-2l.jpg',
                    'bottle_scale'  => 'bottle-scale-xl',
                    'pdf_file'      => 'brochure-2l.pdf',
                    'pdf_title'     => '2 L Product Specification Sheet (PDF)',
                    'is_featured'   => 1,
                    'sort_order'    => 4,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'name'          => '20 L Water Jar',
                    'slug'          => '20l-water-jar',
                    'pack_size'     => '20 Litre',
                    'badge_label'   => 'Bulk & Family',
                    'short_tagline' => 'Large-capacity jar for home storage, dispensers, and bulk requirements.',
                    'description'   => "The SHHIMMERSIP AQUA 20 Litre jar is built for homes, offices, dispensers, and bulk requirements. Filled with the same UV-treated, ozonised, mineral-balanced water and sealed with a tamper-evident cap, it keeps a large volume of pure water ready for daily use with minimal packaging waste.\n\nIdeal for family households, small businesses, clinics, and events that need reliable bulk hydration.",
                    'shelf_life'    => 'Best before 6 months from manufacture',
                    'bottle_type'   => 'Food-grade recyclable PET jar with tamper-evident cap',
                    'purification'  => 'RO + UV Treated + Ozonised',
                    'ingredients'   => 'Treated Water, Added Minerals (Magnesium Sulphate, Potassium Bicarbonate)',
                    'best_for'      => 'Homes, Offices, Dispensers, Clinics, Bulk Supply',
                    'case_pack'     => '1 Jar per carton',
                    'mrp'           => 'Rs. 120 (confirm)',
                    'recycle_note'  => 'Return the empty jar to your supplier for responsible recycling. Recycle value Rs. 15/kg in Maharashtra.',
                    'sodium_mg'     => '0.2 – 0.3 mg',
                    'potassium_mg'  => '0.1 mg',
                    'magnesium_mg'  => '0.5 – 0.6 mg',
                    'calcium_mg'    => '1.2 – 1.5 mg',
                    'cover_image'   => 'jar-20l.jpg',
                    'bottle_scale'  => 'bottle-scale-xl',
                    'pdf_file'      => 'brochure-20l.pdf',
                    'pdf_title'     => '20 L Jar Product Specification Sheet (PDF)',
                    'is_featured'   => 1,
                    'sort_order'    => 5,
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ];

            $slugToId = [];
            foreach ($products as $p) {
                $this->db->table('products')->insert($p);
                $slugToId[$p['slug']] = (int) $this->db->insertID();
            }

            $this->db->table('product_images')->insertBatch([
                ['product_id' => $slugToId['300ml-water-bottle'], 'image' => '300ml-real.jpg', 'caption' => 'Actual 300 ml bottle photograph', 'sort_order' => 1, 'created_at' => $now],
                ['product_id' => $slugToId['300ml-water-bottle'], 'image' => 'range-trio.jpg', 'caption' => 'SHHIMMERSIP AQUA small-pack range', 'sort_order' => 2, 'created_at' => $now],
                ['product_id' => $slugToId['500ml-water-bottle'], 'image' => '500ml-real.jpg', 'caption' => 'Actual 500 ml bottle photograph', 'sort_order' => 1, 'created_at' => $now],
                ['product_id' => $slugToId['500ml-water-bottle'], 'image' => 'range-trio.jpg', 'caption' => 'SHHIMMERSIP AQUA small-pack range', 'sort_order' => 2, 'created_at' => $now],
                ['product_id' => $slugToId['1l-water-bottle'], 'image' => '1l-real.jpg', 'caption' => 'Actual 1 L bottle photograph', 'sort_order' => 1, 'created_at' => $now],
                ['product_id' => $slugToId['1l-water-bottle'], 'image' => 'range-lineup.jpg', 'caption' => 'Complete SHHIMMERSIP AQUA family', 'sort_order' => 2, 'created_at' => $now],
                ['product_id' => $slugToId['2l-water-bottle'], 'image' => '2l-real.jpg', 'caption' => 'Actual 2 L bottle photograph', 'sort_order' => 1, 'created_at' => $now],
                ['product_id' => $slugToId['2l-water-bottle'], 'image' => 'range-lineup.jpg', 'caption' => 'Complete SHHIMMERSIP AQUA family', 'sort_order' => 2, 'created_at' => $now],
                ['product_id' => $slugToId['20l-water-jar'], 'image' => 'jar-20l-detail.jpg', 'caption' => 'Actual 20 L jar photograph', 'sort_order' => 1, 'created_at' => $now],
                ['product_id' => $slugToId['20l-water-jar'], 'image' => 'range-lineup.jpg', 'caption' => 'Complete SHHIMMERSIP AQUA family', 'sort_order' => 2, 'created_at' => $now],
            ]);

            $this->db->table('product_videos')->insertBatch([
                [
                    'product_id'  => $slugToId['1l-water-bottle'],
                    'title'       => 'How Our 1 L Bottle Is Filled & Sealed',
                    'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                    'youtube_id'  => 'M7lc1UVf-VE',
                    'sort_order'  => 1,
                    'created_at'  => $now,
                ],
                [
                    'product_id'  => $slugToId['500ml-water-bottle'],
                    'title'       => '500 ml Bottle Quality & Mineral Check',
                    'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                    'youtube_id'  => 'M7lc1UVf-VE',
                    'sort_order'  => 1,
                    'created_at'  => $now,
                ],
                [
                    'product_id'  => $slugToId['300ml-water-bottle'],
                    'title'       => 'Event & Hospitality Packaging Demo',
                    'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                    'youtube_id'  => 'M7lc1UVf-VE',
                    'sort_order'  => 1,
                    'created_at'  => $now,
                ],
                [
                    'product_id'  => $slugToId['20l-water-jar'],
                    'title'       => '20 L Jar Filling & Tamper-Evident Sealing',
                    'youtube_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                    'youtube_id'  => 'M7lc1UVf-VE',
                    'sort_order'  => 1,
                    'created_at'  => $now,
                ],
            ]);
        }

        // 11. Sample Enquiry
        if ($this->db->table('enquiries')->countAllResults() === 0) {
            $firstProd = $this->db->table('products')->where('slug', '1l-water-bottle')->get()->getRowArray();
            $this->db->table('enquiries')->insert([
                'name'       => 'Rahul Deshmukh',
                'mobile'     => '+91 98220 12345',
                'email'      => 'rahul.sample@example.com',
                'subject'    => 'Wholesale & Distributorship Enquiry',
                'product_id' => $firstProd ? (int) $firstProd['id'] : null,
                'message'    => 'Sample enquiry record: Interested in stocking 1 L, 500 ml, and 20 L jar packs (100 cases/month). Please share dealer rates.',
                'is_read'    => 0,
                'ip_address' => '127.0.0.1',
                'created_at' => $now,
            ]);
        }
    }
}
