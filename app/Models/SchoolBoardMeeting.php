<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolBoardMeeting extends Model
{
    use HasFactory;

    protected $table = 'school_board_meetings';
    protected $primaryKey = 'meetingID';

    protected $fillable = [
        'schoolID',
        'committeeID',
        'title',
        'meeting_type',
        'meeting_date',
        'start_time',
        'end_time',
        'venue',
        'meeting_link',
        'meeting_platform',
        'agenda',
        'status',
        'chair_memberID',
        'notes',
    ];

    protected $casts = [
        'meeting_date' => 'date',
    ];

    public function committee()
    {
        return $this->belongsTo(SchoolBoardCommittee::class, 'committeeID', 'committeeID');
    }

    public function chair()
    {
        return $this->belongsTo(SchoolBoardMember::class, 'chair_memberID', 'memberID');
    }

    public function attendees()
    {
        return $this->belongsToMany(
            SchoolBoardMember::class,
            'school_board_meeting_attendees',
            'meetingID',
            'memberID'
        )->withPivot(['id', 'attendance_status', 'schoolID'])
            ->withTimestamps();
    }

    public function meetingAttendees()
    {
        return $this->hasMany(SchoolBoardMeetingAttendee::class, 'meetingID', 'meetingID');
    }

    public function minute()
    {
        return $this->hasOne(SchoolBoardMinute::class, 'meetingID', 'meetingID');
    }

    public function resolutions()
    {
        return $this->hasMany(SchoolBoardResolution::class, 'meetingID', 'meetingID');
    }

    public function actionItems()
    {
        return $this->hasMany(SchoolBoardActionItem::class, 'meetingID', 'meetingID');
    }

    public function comments()
    {
        return $this->hasMany(SchoolBoardMeetingComment::class, 'meetingID', 'meetingID');
    }

    public function startsAt(): Carbon
    {
        $date = $this->meeting_date
            ? $this->meeting_date->format('Y-m-d')
            : now()->format('Y-m-d');
        $time = $this->start_time
            ? substr((string) $this->start_time, 0, 5)
            : '00:00';

        return Carbon::parse($date . ' ' . $time);
    }

    public function hasStarted(): bool
    {
        return now()->greaterThanOrEqualTo($this->startsAt());
    }

    public function isUpcoming(): bool
    {
        return $this->status === 'Scheduled' && !$this->hasStarted();
    }

    public function allowsMinutes(): bool
    {
        return in_array($this->status, ['Ongoing', 'Completed'], true);
    }

    public function hasMeetingLink(): bool
    {
        return !empty($this->meeting_link);
    }

    public function joinUrl(): ?string
    {
        $url = trim((string) ($this->meeting_link ?? ''));
        if ($url === '') {
            return null;
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        return $url;
    }

    public function platformLabel(): string
    {
        $platform = strtolower(trim((string) ($this->meeting_platform ?? '')));
        if ($platform !== '') {
            return match ($platform) {
                'zoom' => 'Zoom',
                'google_meet', 'meet', 'google meet' => 'Google Meet',
                'teams', 'microsoft_teams' => 'Microsoft Teams',
                'webex' => 'Webex',
                default => ucfirst(str_replace('_', ' ', $platform)),
            };
        }

        $url = strtolower((string) $this->meeting_link);
        if (str_contains($url, 'zoom.')) {
            return 'Zoom';
        }
        if (str_contains($url, 'meet.google.') || str_contains($url, 'google.com/meet')) {
            return 'Google Meet';
        }
        if (str_contains($url, 'teams.microsoft.') || str_contains($url, 'teams.live.')) {
            return 'Microsoft Teams';
        }
        if (str_contains($url, 'webex.')) {
            return 'Webex';
        }

        return 'Online meeting';
    }

    public static function detectPlatform(?string $link): ?string
    {
        $url = strtolower(trim((string) $link));
        if ($url === '') {
            return null;
        }
        if (str_contains($url, 'zoom.')) {
            return 'zoom';
        }
        if (str_contains($url, 'meet.google.') || str_contains($url, 'google.com/meet')) {
            return 'google_meet';
        }
        if (str_contains($url, 'teams.microsoft.') || str_contains($url, 'teams.live.')) {
            return 'microsoft_teams';
        }
        if (str_contains($url, 'webex.')) {
            return 'webex';
        }

        return 'other';
    }

    public static function normalizeMeetingLink(?string $link): ?string
    {
        $url = trim((string) $link);
        if ($url === '') {
            return null;
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        return $url;
    }

    /**
     * Promote Scheduled meetings to Ongoing once start time has arrived.
     */
    public static function syncOngoingStatusesForSchool(int $schoolID): void
    {
        $meetings = static::where('schoolID', $schoolID)
            ->where('status', 'Scheduled')
            ->get();

        foreach ($meetings as $meeting) {
            if ($meeting->hasStarted()) {
                $meeting->update(['status' => 'Ongoing']);
            }
        }
    }
}
