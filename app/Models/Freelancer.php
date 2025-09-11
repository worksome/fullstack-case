<?php

namespace App\Models;

use Database\Factories\FreelancerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Freelancer extends Model
{
    /** @use HasFactory<FreelancerFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'currency',
        'market',
        'country',
        'city',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'avatar',
    ];

    /**
     * Get the companies for the freelancer.
     */
    public function companies()
    {
        return $this->belongsToMany(Company::class);
    }

    /**
     * Generate initials for the freelancer avatar.
     */
    public function getAvatarAttribute(): string
    {
        if (empty($this->name)) {
            return '?';
        }

        // Split name into words and get first letter of each
        $words = explode(' ', trim($this->name));
        $initials = '';

        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
        }

        // Limit to maximum 2 initials
        return substr($initials, 0, 2);
    }
}
