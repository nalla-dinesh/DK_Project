<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShhimmersipTables extends Migration
{
    public function up(): void
    {
        // 1. admins
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'last_login_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('admins', true);

        // 2. site_settings (single row)
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'site_name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'tagline'            => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => ''],
            'company_name'       => ['type' => 'VARCHAR', 'constraint' => 200, 'default' => ''],
            'description'        => ['type' => 'TEXT', 'null' => true],
            'logo'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'favicon'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'phone'              => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => ''],
            'email'              => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => ''],
            'fssai_no'           => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => ''],
            'whatsapp_number'    => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => ''],
            'whatsapp_message'   => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'whatsapp_home_only' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'facebook_url'       => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'instagram_url'      => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'youtube_url'        => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'linkedin_url'       => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'twitter_url'        => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('site_settings', true);

        // 3. branches (multiple locations)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'label_badge'   => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Branch'],
            'address'       => ['type' => 'TEXT'],
            'city'          => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => ''],
            'state'         => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'Maharashtra'],
            'pincode'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => ''],
            'phone'         => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => ''],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => ''],
            'map_embed_url' => ['type' => 'TEXT', 'null' => true],
            'map_query'     => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'is_primary'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'sort_order'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('branches', true);

        // 4. about_us (single row)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'page_title'    => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => 'About Us'],
            'banner_image'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'heading'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'feature_image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'mission'       => ['type' => 'TEXT', 'null' => true],
            'vision'        => ['type' => 'TEXT', 'null' => true],
            'values_title'  => ['type' => 'VARCHAR', 'constraint' => 200, 'default' => ''],
            'values_text'   => ['type' => 'TEXT', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('about_us', true);

        // 5. sliders
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'eyebrow'     => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => ''],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'subtitle'    => ['type' => 'VARCHAR', 'constraint' => 300, 'default' => ''],
            'theme'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'light'],
            'show_badges' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'btn1_text'   => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => ''],
            'btn1_link'   => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'btn2_text'   => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => ''],
            'btn2_link'   => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'sort_order'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('sliders', true);

        // 6. gallery_images
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'category'   => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'products'],
            'image'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('gallery_images', true);

        // 7. gallery_videos
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'description' => ['type' => 'TEXT', 'null' => true],
            'youtube_url' => ['type' => 'VARCHAR', 'constraint' => 255],
            'youtube_id'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'thumbnail'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'duration'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => ''],
            'sort_order'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('gallery_videos', true);

        // 8. products
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'          => ['type' => 'VARCHAR', 'constraint' => 190, 'unique' => true],
            'pack_size'     => ['type' => 'VARCHAR', 'constraint' => 50],
            'badge_label'   => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => ''],
            'short_tagline' => ['type' => 'VARCHAR', 'constraint' => 220, 'default' => ''],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'shelf_life'    => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'Best before 6 months from manufacture'],
            'bottle_type'   => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'Food-grade 100% recyclable PET'],
            'purification'  => ['type' => 'VARCHAR', 'constraint' => 180, 'default' => 'RO + UV Treated + Ozonised'],
            'ingredients'   => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'Treated Water, Added Minerals (MgSO4, KHCO3)'],
            'best_for'      => ['type' => 'VARCHAR', 'constraint' => 200, 'default' => ''],
            'case_pack'     => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => ''],
            'mrp'           => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => ''],
            'recycle_note'  => ['type' => 'VARCHAR', 'constraint' => 200, 'default' => 'Crush the bottle after use. Recycle value Rs. 15/kg in MH.'],
            'sodium_mg'     => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => '0.2 – 0.3 mg'],
            'potassium_mg'  => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => '0.1 mg'],
            'magnesium_mg'  => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => '0.5 – 0.6 mg'],
            'calcium_mg'    => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => '1.2 – 1.5 mg'],
            'cover_image'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'bottle_scale'  => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'bottle-scale-lg'],
            'pdf_file'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'pdf_title'     => ['type' => 'VARCHAR', 'constraint' => 180, 'default' => ''],
            'is_featured'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products', true);

        // 9. product_images
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'image'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'caption'    => ['type' => 'VARCHAR', 'constraint' => 200, 'default' => ''],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_images', true);

        // 10. product_videos
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'youtube_url' => ['type' => 'VARCHAR', 'constraint' => 255],
            'youtube_id'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'sort_order'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_videos', true);

        // 11. enquiries
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'mobile'     => ['type' => 'VARCHAR', 'constraint' => 40],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => ''],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 180, 'default' => 'General Enquiry'],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'message'    => ['type' => 'TEXT'],
            'is_read'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'default' => ''],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('enquiries', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('enquiries', true);
        $this->forge->dropTable('product_videos', true);
        $this->forge->dropTable('product_images', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('gallery_videos', true);
        $this->forge->dropTable('gallery_images', true);
        $this->forge->dropTable('sliders', true);
        $this->forge->dropTable('about_us', true);
        $this->forge->dropTable('branches', true);
        $this->forge->dropTable('site_settings', true);
        $this->forge->dropTable('admins', true);
    }
}
