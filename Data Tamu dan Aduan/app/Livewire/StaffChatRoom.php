<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;
use Illuminate\Support\Facades\Auth;

class StaffChatRoom extends Component
{
    use WithFileUploads;

    public $konsultasiId;
    public $message = '';
    public $attachments = [];

    public $metode_penanganan;
    public $jadwal_pertemuan;
    public $link_gmeet;
    public $catatan_staff;

    public $showScheduleModal = false;

    public function mount($konsultasiId)
    {
        $this->konsultasiId = $konsultasiId;
        $konsultasi = KonsultasiOnline::findOrFail($konsultasiId);
        $user = Auth::user();

        if ($user && !$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                session()->flash('error', 'Akses Ditolak: Anda tidak berwenang mengakses permohonan milik Bidang lain.');
                return;
            }
        }

        $this->metode_penanganan = $konsultasi->metode_penanganan ?? 'gmeet';
        $this->jadwal_pertemuan = $konsultasi->jadwal_pertemuan ? $konsultasi->jadwal_pertemuan->format('Y-m-d\TH:i') : '';
        $this->link_gmeet = $konsultasi->link_gmeet;
        $this->catatan_staff = $konsultasi->catatan_staff;

        if (!$konsultasi->staff_id && $user) {
            if ($user->hasRole('Super Admin') || !$konsultasi->bidang_id || $konsultasi->bidang_id == $user->bidang_id) {
                $konsultasi->update([
                    'staff_id' => $user->id,
                    'bidang_id' => $konsultasi->bidang_id ?? $user->bidang_id,
                    'status' => $konsultasi->status === 'submitted' ? 'in_chat' : $konsultasi->status
                ]);
            }
        }
    }

    public function updatedAttachments()
    {
        $this->validate([
            'attachments.*' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif,pdf,doc,docx|max:2048',
        ], [
            'attachments.*.mimes' => 'Format salah satu berkas tidak didukung! Harap unggah foto (PNG, JPG, WEBP, GIF) atau dokumen (PDF, DOC, DOCX). Berkas video tidak diizinkan.',
            'attachments.*.max' => 'Ukuran berkas terlalu besar! Maksimal 2 MB per berkas.',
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
        return 's3';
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
        $this->validate([
            'attachments.*' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif,pdf,doc,docx|max:2048',
        ], [
            'attachments.*.mimes' => 'Format salah satu berkas tidak didukung! Harap unggah foto (PNG, JPG, WEBP, GIF) atau dokumen (PDF, DOC, DOCX). Berkas video tidak diizinkan.',
            'attachments.*.max' => 'Ukuran berkas terlalu besar! Maksimal 2 MB per berkas.',
        ]);

        $messageText = trim((string)$this->message);
        if ($messageText === '' && empty($this->attachments)) {
            return;
        }

        $konsultasi = KonsultasiOnline::find($this->konsultasiId);
        if (!$konsultasi) return;

        $user = Auth::user();
        if ($user && !$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                session()->flash('error', 'Akses Ditolak: Anda tidak dapat mengirim pesan pada bidang lain.');
                return;
            }
        }

        $disk = $this->getStorageDisk();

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
                    continue;
                }

                $msgContent = ($idx === 0) ? $messageText : '';

                KonsultasiMessage::create([
                    'konsultasi_id' => $this->konsultasiId,
                    'sender_id' => Auth::id(),
                    'sender_type' => 'staff',
                    'message' => $msgContent,
                    'attachment_path' => $attachmentPath,
                    'attachment_type' => $attachmentType,
                ]);
            }
        } else {
            KonsultasiMessage::create([
                'konsultasi_id' => $this->konsultasiId,
                'sender_id' => Auth::id(),
                'sender_type' => 'staff',
                'message' => $messageText,
                'attachment_path' => null,
                'attachment_type' => null,
            ]);
        }

        if ($konsultasi->status === 'submitted') {
            $konsultasi->update([
                'status' => 'in_chat',
                'staff_id' => $konsultasi->staff_id ?? Auth::id()
            ]);
        }

        $this->reset(['message', 'attachments']);
        $this->dispatch('messageSent');
    }

    public function setSchedule()
    {
        $this->validate([
            'metode_penanganan' => 'required|in:tatap_muka,gmeet,chat_only',
            'jadwal_pertemuan' => 'required_if:metode_penanganan,tatap_muka,gmeet|nullable',
            'link_gmeet' => 'required_if:metode_penanganan,gmeet|nullable|url',
        ]);

        $newStatus = match ($this->metode_penanganan) {
            'tatap_muka' => 'scheduled_office',
            'gmeet' => 'scheduled_gmeet',
            default => 'in_chat',
        };

        $konsultasi = KonsultasiOnline::findOrFail($this->konsultasiId);
        $user = Auth::user();

        if ($user && !$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                session()->flash('error', 'Akses ditolak.');
                return;
            }
        }

        $konsultasi->update([
            'metode_penanganan' => $this->metode_penanganan,
            'jadwal_pertemuan' => $this->jadwal_pertemuan ? date('Y-m-d H:i:s', strtotime($this->jadwal_pertemuan)) : null,
            'link_gmeet' => $this->link_gmeet,
            'catatan_staff' => $this->catatan_staff,
            'status' => $newStatus,
        ]);

        $scheduleText = "📅 *INFORMASI PENANGANAN KONSULTASI*\n";
        if ($this->metode_penanganan === 'tatap_muka') {
            $scheduleText .= "Silakan datang langsung ke Kantor BKPSDM pada:\n" .
                "• Tanggal & Jam: " . date('d-m-Y H:i', strtotime($this->jadwal_pertemuan)) . " WIB\n" .
                "• Catatan: " . ($this->catatan_staff ?? 'Membawa berkas kelengkapan.');
        } elseif ($this->metode_penanganan === 'gmeet') {
            $scheduleText .= "Konsultasi akan dilaksanakan secara Online via Google Meet:\n" .
                "• Tanggal & Jam: " . date('d-m-Y H:i', strtotime($this->jadwal_pertemuan)) . " WIB\n" .
                "• Link Google Meet: " . $this->link_gmeet . "\n" .
                "• Catatan: " . ($this->catatan_staff ?? 'Mohon hadir 5 menit sebelum jadwal.');
        }

        KonsultasiMessage::create([
            'konsultasi_id' => $this->konsultasiId,
            'sender_id' => Auth::id(),
            'sender_type' => 'staff',
            'message' => $scheduleText,
        ]);

        $this->showScheduleModal = false;
        session()->flash('success', 'Jadwal penanganan berhasil diperbarui.');
    }

    public function closeKonsultasi()
    {
        $konsultasi = KonsultasiOnline::findOrFail($this->konsultasiId);
        $user = Auth::user();

        if ($user && !$user->hasRole('Super Admin')) {
            if ($konsultasi->bidang_id && $user->bidang_id && $konsultasi->bidang_id != $user->bidang_id && $konsultasi->staff_id != $user->id) {
                session()->flash('error', 'Akses ditolak.');
                return;
            }
        }

        $konsultasi->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        KonsultasiMessage::create([
            'konsultasi_id' => $this->konsultasiId,
            'sender_id' => Auth::id(),
            'sender_type' => 'staff',
            'message' => "✅ *KONSULTASI TELAH SELESAI*\nTerima kasih telah menggunakan Layanan Online BKPSDM. Mohon kesediaannya untuk mengisi survei kepuasan layanan kami.",
        ]);

        session()->flash('success', 'Konsultasi berhasil ditutup.');
    }

    public function render()
    {
        $konsultasi = KonsultasiOnline::with(['asn', 'kategori', 'bidang'])->findOrFail($this->konsultasiId);
        $messages = KonsultasiMessage::where('konsultasi_id', $this->konsultasiId)->with('sender')->oldest()->get();

        // Mark as read for staff
        KonsultasiMessage::where('konsultasi_id', $this->konsultasiId)
            ->where('sender_type', 'asn')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('livewire.staff-chat-room', [
            'konsultasi' => $konsultasi,
            'messages' => $messages,
        ]);
    }
}
