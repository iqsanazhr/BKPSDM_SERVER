<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;

class AsnChatRoom extends Component
{
    use WithFileUploads;

    public $kodeTiket;
    public $message = '';
    public $attachments = [];

    public function mount($kodeTiket)
    {
        $this->kodeTiket = $kodeTiket;
    }

    public function updatedAttachments()
    {
        $this->validate([
            'attachments.*' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif,pdf,doc,docx|max:10240',
        ], [
            'attachments.*.mimes' => 'Format salah satu berkas tidak didukung! Harap unggah foto (PNG, JPG, WEBP, GIF) atau dokumen (PDF, DOC, DOCX). Berkas video tidak diizinkan.',
            'attachments.*.max' => 'Ukuran berkas terlalu besar! Maksimal 10 MB per berkas.',
        ]);
    }

    public function removeAttachment($index)
    {
        if (isset($this->attachments[$index])) {
            unset($this->attachments[$index]);
            $this->attachments = array_values($this->attachments);
        }
    }

    private function getStorageDisk()
    {
        $hasAws = (bool) (env('AWS_ACCESS_KEY_ID') || env('AWS_ENDPOINT') || config('filesystems.disks.s3.key'));
        return ($hasAws || config('filesystems.default') === 's3') ? 's3' : config('filesystems.default', 'public');
    }

    private function compressAndStoreImage($file, $pathPrefix = 'layanan_online/attachments')
    {
        $disk = $this->getStorageDisk();
        $mime = $file->getMimeType();
        $tempPath = $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());

        if (!str_contains($mime, 'image') || !extension_loaded('gd')) {
            return $file->store($pathPrefix, $disk);
        }

        try {
            list($width, $height) = getimagesize($tempPath);
            if (!$width || !$height) {
                return $file->store($pathPrefix, $disk);
            }

            $maxDimension = 1024;
            $newWidth = $width;
            $newHeight = $height;

            if ($width > $maxDimension || $height > $maxDimension) {
                $ratio = min($maxDimension / $width, $maxDimension / $height);
                $newWidth = (int)round($width * $ratio);
                $newHeight = (int)round($height * $ratio);
            }

            $srcImage = match($extension) {
                'jpg', 'jpeg' => @imagecreatefromjpeg($tempPath),
                'png' => @imagecreatefrompng($tempPath),
                'webp' => @imagecreatefromwebp($tempPath),
                'gif' => @imagecreatefromgif($tempPath),
                default => null
            };

            if (!$srcImage) {
                return $file->store($pathPrefix, $disk);
            }

            $dstImage = imagecreatetruecolor($newWidth, $newHeight);

            if (in_array($extension, ['png', 'webp', 'gif'])) {
                imagealphablending($dstImage, false);
                imagesavealpha($dstImage, true);
                $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
                imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            ob_start();
            imagejpeg($dstImage, null, 65);
            $imageData = ob_get_clean();

            imagedestroy($srcImage);
            imagedestroy($dstImage);

            $filename = \Illuminate\Support\Str::random(40) . '.jpg';
            $relativePath = $pathPrefix . '/' . $filename;

            \Illuminate\Support\Facades\Storage::disk($disk)->put($relativePath, $imageData);

            return $relativePath;
        } catch (\Throwable $e) {
            return $file->store($pathPrefix, $disk);
        }
    }

    public function sendMessage()
    {
        $konsultasi = KonsultasiOnline::where('kode_tiket', $this->kodeTiket)->firstOrFail();
        $disk = $this->getStorageDisk();

        if ($konsultasi->status === 'closed') {
            return;
        }

        $this->validate([
            'attachments.*' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif,pdf,doc,docx|max:10240',
        ], [
            'attachments.*.mimes' => 'Format salah satu berkas tidak didukung! Harap unggah foto (PNG, JPG, WEBP, GIF) atau dokumen (PDF, DOC, DOCX). Berkas video tidak diizinkan.',
            'attachments.*.max' => 'Ukuran berkas terlalu besar! Maksimal 10 MB per berkas.',
        ]);

        $messageText = trim((string)$this->message);
        if ($messageText === '' && empty($this->attachments)) {
            return;
        }

        if (!empty($this->attachments)) {
            foreach ($this->attachments as $idx => $file) {
                $attachmentPath = null;
                $attachmentType = null;

                try {
                    $mime = $file->getMimeType();
                    if (str_contains($mime, 'image')) {
                        $attachmentType = 'image';
                        $attachmentPath = $this->compressAndStoreImage($file);
                    } else {
                        $attachmentType = 'document';
                        $attachmentPath = $file->store('layanan_online/attachments', $disk);
                    }
                } catch (\Throwable $e) {
                    \Log::error('AsnChatRoom upload error: ' . $e->getMessage());
                    try {
                        $attachmentPath = $file->store('layanan_online/attachments', 'public');
                        $attachmentType = str_contains($file->getMimeType(), 'image') ? 'image' : 'document';
                    } catch (\Throwable $e2) {
                        \Log::error('AsnChatRoom fallback store failed: ' . $e2->getMessage());
                        continue;
                    }
                }

                $msgContent = ($idx === 0) ? $messageText : '';

                KonsultasiMessage::create([
                    'konsultasi_id' => $konsultasi->id,
                    'sender_type' => 'asn',
                    'message' => $msgContent,
                    'attachment_path' => $attachmentPath,
                    'attachment_type' => $attachmentType,
                ]);
            }
        } else {
            KonsultasiMessage::create([
                'konsultasi_id' => $konsultasi->id,
                'sender_type' => 'asn',
                'message' => $messageText,
                'attachment_path' => null,
                'attachment_type' => null,
            ]);
        }

        $this->reset(['message', 'attachments']);
        $this->dispatch('messageSent');
    }

    public function render()
    {
        $konsultasi = KonsultasiOnline::with(['kategori', 'bidang', 'staff'])->where('kode_tiket', $this->kodeTiket)->firstOrFail();
        $messages = KonsultasiMessage::with('sender')->where('konsultasi_id', $konsultasi->id)->oldest()->get();
        $surveyUrl = config('app.survey_url', 'http://127.0.0.1:8001');

        return view('livewire.asn-chat-room', [
            'konsultasi' => $konsultasi,
            'messages' => $messages,
            'surveyUrl' => $surveyUrl,
        ]);
    }
}
