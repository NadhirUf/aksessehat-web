<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Visit extends Model
{
    public const STATUS_TERJADWAL = 'terjadwal';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS_LABELS = [
        self::STATUS_TERJADWAL => 'Terjadwal',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    public const QUEUE_MENUNGGU_CHECKIN = 'menunggu_checkin';
    public const QUEUE_CHECKIN = 'checkin';
    public const QUEUE_DIPANGGIL = 'dipanggil';
    public const QUEUE_DIPERIKSA = 'diperiksa';
    public const QUEUE_SELESAI = 'selesai';
    public const QUEUE_DIBATALKAN = 'dibatalkan';

    public const QUEUE_STATUS_LABELS = [
        self::QUEUE_MENUNGGU_CHECKIN => 'Menunggu Check-in',
        self::QUEUE_CHECKIN => 'Sudah Check-in di Loket',
        self::QUEUE_DIPANGGIL => 'Dipanggil ke Ruangan',
        self::QUEUE_DIPERIKSA => 'Sedang Diperiksa Dokter',
        self::QUEUE_SELESAI => 'Selesai',
        self::QUEUE_DIBATALKAN => 'Dibatalkan',
    ];

    public const GUARANTORS = [
        'BPJS Kesehatan' => 'BPJS Kesehatan',
        'Umum / Mandiri' => 'Umum / Mandiri',
        'Asuransi Swasta' => 'Asuransi Swasta',
    ];

    protected $fillable = [
        'hospital_id',
        'department',
        'doctor_name',
        'room_name',
        'guarantor',
        'scheduled_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'called_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Visit $visit): void {
            if (! filled($visit->booking_code)) {
                $visit->booking_code = self::generateUniqueBookingCode();
            }

            if (! filled($visit->qr_token)) {
                $visit->qr_token = self::generateUniqueQrToken($visit->booking_code);
            }

            if ($visit->queue_number === null && $visit->hospital_id && $visit->scheduled_at) {
                $visit->queue_number = self::nextQueueNumberFor(
                    (int) $visit->hospital_id,
                    Carbon::parse($visit->scheduled_at)
                );
            }

            if (! filled($visit->queue_status)) {
                $visit->queue_status = match ($visit->status) {
                    self::STATUS_SELESAI => self::QUEUE_SELESAI,
                    self::STATUS_DIBATALKAN => self::QUEUE_DIBATALKAN,
                    default => self::QUEUE_MENUNGGU_CHECKIN,
                };
            }

            if (! filled($visit->guarantor)) {
                $visit->guarantor = 'Umum / Mandiri';
            }
        });

        static::updating(function (Visit $visit): void {
            if ($visit->isDirty('status')) {
                if ($visit->status === self::STATUS_SELESAI) {
                    $visit->queue_status = self::QUEUE_SELESAI;
                } elseif ($visit->status === self::STATUS_DIBATALKAN) {
                    $visit->queue_status = self::QUEUE_DIBATALKAN;
                }
            }
        });
    }

    public static function generateUniqueBookingCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (self::query()->where('booking_code', $code)->exists());

        return $code;
    }

    public static function generateUniqueQrToken(string $bookingCode): string
    {
        do {
            $token = strtoupper($bookingCode) . '-' . Str::upper(Str::random(6));
        } while (self::query()->where('qr_token', $token)->exists());

        return $token;
    }

    public static function nextQueueNumberFor(int $hospitalId, Carbon $scheduledAt): int
    {
        $max = self::query()
            ->where('hospital_id', $hospitalId)
            ->whereDate('scheduled_at', $scheduledAt->toDateString())
            ->max('queue_number');

        return ((int) $max) + 1;
    }

    public function canBeModifiedByCaregiver(): bool
    {
        return $this->status === self::STATUS_TERJADWAL;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function queueLabel(): string
    {
        return self::QUEUE_STATUS_LABELS[$this->queue_status] ?? $this->queue_status;
    }

    public function estimatedWindowLabel(): string
    {
        if (! $this->scheduled_at) {
            return '-';
        }

        $start = $this->scheduled_at->copy()->subMinutes(15)->format('H:i');
        $end = $this->scheduled_at->copy()->addMinutes(15)->format('H:i');

        return "{$start} - {$end}";
    }

    public function ticketUrl(): string
    {
        return route('ticket.show', ['qrToken' => $this->qr_token]);
    }

    public function roomGuideUrl(): string
    {
        return route('ticket.guide', ['qrToken' => $this->qr_token]);
    }

    public function maskedPatientName(): string
    {
        $name = trim((string) ($this->patient?->name ?? 'Pasien'));

        return collect(preg_split('/\s+/', $name) ?: [])
            ->filter()
            ->map(function (string $part): string {
                $length = mb_strlen($part);
                if ($length <= 1) {
                    return $part;
                }

                return mb_substr($part, 0, 1) . str_repeat('*', min($length - 1, 4));
            })
            ->implode(' ');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function reads(): HasMany
    {
        return $this->hasMany(VisitRead::class);
    }

    public function unreadCountFor(User $user): int
    {
        return $this->messages()->unreadFor($user)->count();
    }

    public function markReadBy(User $user): void
    {
        $this->reads()->updateOrCreate(
            ['user_id' => $user->id],
            ['last_read_at' => now()]
        );
    }

    public function scopeWithUnreadFor(Builder $query, User $user): Builder
    {
        return $query->withCount([
            'messages as unread_count' => fn ($q) => $q->unreadFor($user),
        ]);
    }
}
