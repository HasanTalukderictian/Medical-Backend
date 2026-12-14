<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/** Website er "Request a medicine" form theke asha request */
class MedicineRequest extends Model
{
    /** Prescription private disk e thake (public link nai, admin signed link diye dekhe) */
    public const DISK = 'local';
    public const DIR = 'medicine-prescriptions';

    public const MAX_FILES = 5;
    public const FILE_MAX_KB = 10240;
    public const MAX_MEDICINES = 10;

    public const URGENCIES = ['regular', 'urgent'];

    public const STATUSES = ['new', 'quoted', 'ordered', 'delivered', 'cancelled'];

    public const PER_PAGE = 10;

    /** Bangladesh er 64 district + Other (website er list er sathe mile) */
    public const DISTRICTS = [
        'Bagerhat', 'Bandarban', 'Barguna', 'Barishal', 'Bhola', 'Bogura',
        'Brahmanbaria', 'Chandpur', 'Chapainawabganj', 'Chattogram', 'Chuadanga', "Cox's Bazar",
        'Cumilla', 'Dhaka', 'Dinajpur', 'Faridpur', 'Feni', 'Gaibandha',
        'Gazipur', 'Gopalganj', 'Habiganj', 'Jamalpur', 'Jashore', 'Jhalokathi',
        'Jhenaidah', 'Joypurhat', 'Khagrachhari', 'Khulna', 'Kishoreganj', 'Kurigram',
        'Kushtia', 'Lakshmipur', 'Lalmonirhat', 'Madaripur', 'Magura', 'Manikganj',
        'Meherpur', 'Moulvibazar', 'Munshiganj', 'Mymensingh', 'Naogaon', 'Narail',
        'Narayanganj', 'Narsingdi', 'Natore', 'Netrokona', 'Nilphamari', 'Noakhali',
        'Pabna', 'Panchagarh', 'Patuakhali', 'Pirojpur', 'Rajbari', 'Rajshahi',
        'Rangamati', 'Rangpur', 'Satkhira', 'Shariatpur', 'Sherpur', 'Sirajganj',
        'Sunamganj', 'Sylhet', 'Tangail', 'Thakurgaon',
        'Other',
    ];

    protected $fillable = [
        'ref_code', 'name', 'phone', 'email', 'district', 'doctor', 'urgency',
        'medicines', 'prescriptions', 'notes',
        'status', 'admin_note', 'ip', 'handled_by',
    ];

    protected $casts = [
        'medicines' => 'array',
        'prescriptions' => 'array',
    ];

    protected static function booted(): void
    {
        // Request muchle prescription file o muche
        static::deleted(function (MedicineRequest $item) {
            $item->deleteFiles();
        });
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function deleteFiles(): void
    {
        foreach ((array) $this->prescriptions as $f) {
            if (! empty($f['path'])) {
                Storage::disk(self::DISK)->delete($f['path']);
            }
        }
    }

    /** "MED-7KQ2XM" er moto notun code (ager kono tar sathe mile na) */
    public static function newRefCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // O, 0, I, 1 nai (phone e bola shohoj)
        do {
            $code = 'MED-';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (static::where('ref_code', $code)->exists());

        return $code;
    }
}
