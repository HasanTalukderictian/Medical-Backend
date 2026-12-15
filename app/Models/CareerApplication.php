<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/** Website er "Apply Now" form theke asha application */
class CareerApplication extends Model
{
    public const STATUSES = ['new', 'shortlisted', 'interview', 'hired', 'rejected'];

    public const EXPERIENCE = ['entry', '1-2', '3-5', '5-10', '10+'];

    public const NOTICE = ['immediate', '15-days', '30-days', '45-days', '60-days', '90-days'];

    public const PER_PAGE = 10;

    /** CV: private "local" disk er ei folder e thake (storage/app/career-cvs) */
    public const CV_DIR = 'career-cvs';
    public const CV_MAX_KB = 5120;
    public const CV_TYPES = ['pdf', 'doc', 'docx'];

    public const COVER_MAX = 3000;

    protected $fillable = [
        'ref_code', 'career_job_id', 'job_title', 'full_name', 'email', 'phone',
        'experience', 'current_company', 'designation', 'notice_period', 'cover_letter',
        'cv_path', 'cv_name', 'cv_size', 'status', 'admin_note', 'ip', 'handled_by',
    ];

    protected $casts = [
        'cv_size' => 'integer',
    ];

    protected static function booted(): void
    {
        // Application delete hole CV file o muche jay
        static::deleted(function (self $item) {
            if ($item->cv_path) {
                Storage::disk('local')->delete($item->cv_path);
            }
        });
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(CareerJob::class, 'career_job_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** "JOB-7KQ2XM" er moto notun code */
    public static function newRefCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = 'JOB-';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (static::where('ref_code', $code)->exists());

        return $code;
    }
}
