<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name', 'slug', 'pack_size', 'badge_label', 'short_tagline', 'description',
        'shelf_life', 'bottle_type', 'purification', 'ingredients', 'best_for',
        'case_pack', 'mrp', 'recycle_note',
        'sodium_mg', 'potassium_mg', 'magnesium_mg', 'calcium_mg',
        'cover_image', 'bottle_scale', 'pdf_file', 'pdf_title',
        'is_featured', 'sort_order', 'status',
    ];

    public function getActive(bool $featuredOnly = false): array
    {
        $builder = $this->where('status', 1);
        if ($featuredOnly) {
            $builder->where('is_featured', 1);
        }
        return $builder->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
    }

    public function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug    = slugify($baseSlug);
        $attempt = $slug;
        $counter = 2;
        while (true) {
            $q = $this->where('slug', $attempt);
            if ($ignoreId !== null) {
                $q->where('id !=', $ignoreId);
            }
            if (! $q->first()) {
                return $attempt;
            }
            $attempt = $slug . '-' . $counter;
            $counter++;
        }
    }
}
