<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonsultasiMessage extends Model
{
    use HasFactory;

    protected $table = 'konsultasi_messages';

    protected $fillable = [
        'konsultasi_id',
        'sender_id',
        'sender_type',
        'message',
        'attachment_path',
        'attachment_type',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    protected $appends = [
        'attachment_url',
    ];

    public function getAttachmentUrlAttribute()
    {
        if (!$this->attachment_path) {
            return null;
        }

        if (str_starts_with($this->attachment_path, 'http://') || str_starts_with($this->attachment_path, 'https://')) {
            return $this->attachment_path;
        }

        $disk = config('filesystems.default', 'public');
        $hasAws = (bool) (env('AWS_ACCESS_KEY_ID') || env('AWS_ENDPOINT') || config('filesystems.disks.s3.key'));

        if ($disk === 's3' || $hasAws) {
            try {
                $cacheKey = 's3_url_' . md5($this->attachment_path);
                return \Illuminate\Support\Facades\Cache::remember($cacheKey, 3600, function () {
                    return \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl(
                        $this->attachment_path,
                        now()->addDays(7)
                    );
                });
            } catch (\Throwable $e) {
                try {
                    return \Illuminate\Support\Facades\Storage::disk('s3')->url($this->attachment_path);
                } catch (\Throwable $e2) {
                    $path = ltrim($this->attachment_path, '/');
                    return asset('storage/' . $path);
                }
            }
        }

        $path = ltrim($this->attachment_path, '/');

        // Pengecekan file fisik lokal
        $localExists = \Illuminate\Support\Facades\Storage::disk('public')->exists($path);
        if ($localExists) {
            return asset('storage/' . $path);
        }

        // Jika file tidak ada di storage lokal saat ini (dikirim dari aplikasi seberang)
        if (str_starts_with($path, 'layanan_online/')) {
            $layananUrl = env('LAYANANONLINE_APP_URL', 'http://127.0.0.1:8002');
            $dataTamuUrl = env('DATATAMU_APP_URL', 'http://127.0.0.1:8000');
            
            // Jika request saat ini di Layanan Online (8002), namun file ada di Data Tamu (8000)
            if (request()->getHttpHost() === parse_url($layananUrl, PHP_URL_HOST) . ':' . (parse_url($layananUrl, PHP_URL_PORT) ?? 80)) {
                return rtrim($dataTamuUrl, '/') . '/storage/' . $path;
            }
            
            return rtrim($layananUrl, '/') . '/storage/' . $path;
        }

        return asset('storage/' . $path);
    }

    public function konsultasi()
    {
        return $this->belongsTo(KonsultasiOnline::class, 'konsultasi_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
