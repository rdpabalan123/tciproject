<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'vision',
        'mission',
        'core_values',
        'history_text',
        'logo',
        'history_image',
        'community_outreach',
        'tci_government_relations',
        'philippine_embassy_outreach',
        'awards_recognition',
    ];
}
