<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $table = 'profile';

    protected $fillable = [
        'full_name', 'display_title', 'professional_title', 'biography', 'short_bio',
        'location', 'email', 'phone', 'affiliation', 'department', 'address',
        'photo_media_id', 'cv_media_id', 'teaching_since', 'research_principle', 'footer_role',
    ];

    /** @return BelongsTo<Media, $this> */
    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_media_id');
    }

    /** @return BelongsTo<Media, $this> */
    public function cv(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cv_media_id');
    }

    public static function current(): self
    {
        return static::query()->first() ?? new self;
    }
}
