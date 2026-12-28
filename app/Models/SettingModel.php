<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table         = 'site_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = '';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = [
        'site_name', 'tagline', 'company_name', 'description',
        'logo', 'favicon', 'phone', 'email', 'fssai_no',
        'whatsapp_number', 'whatsapp_message', 'whatsapp_home_only',
        'facebook_url', 'instagram_url', 'youtube_url', 'linkedin_url', 'twitter_url',
    ];

    public function getSettings(): array
    {
        return $this->first() ?? [
            'id'                 => 1,
            'site_name'          => 'SHHIMMERSIP AQUA',
            'tagline'            => 'Love For Purity',
            'company_name'       => 'Vishwapream Foods Pvt. Ltd.',
            'description'        => '',
            'logo'               => 'logo.png',
            'favicon'            => 'favicon.png',
            'phone'              => '',
            'email'              => '',
            'fssai_no'           => '',
            'whatsapp_number'    => '',
            'whatsapp_message'   => '',
            'whatsapp_home_only' => 0,
            'facebook_url'       => '',
            'instagram_url'      => '',
            'youtube_url'        => '',
            'linkedin_url'       => '',
            'twitter_url'        => '',
        ];
    }
}
