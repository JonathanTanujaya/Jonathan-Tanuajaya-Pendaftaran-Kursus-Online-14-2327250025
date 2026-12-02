<?php

namespace App\Models;

use App\Enums\CourseStatus;
use App\Enums\VerificationStatus;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'level',
        'price',
        'quota',
        'schedule',
        'thumbnail_path',
        'video_url',
        'status',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'level' => 'Pemula',
        'status' => CourseStatus::ACTIVE->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quota' => 'integer',
            'status' => CourseStatus::class,
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function approvedEnrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class)->where('status', VerificationStatus::APPROVED);
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::ACTIVE);
    }

    public function remainingQuota(): int
    {
        $used = array_key_exists('approved_enrollments_count', $this->attributes)
            ? (int) $this->attributes['approved_enrollments_count']
            : $this->approvedEnrollments()->count();

        return max(0, $this->quota - $used);
    }
}
