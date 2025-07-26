<?php

namespace App\Services;

use App\Models\User;
use App\Models\Badge;
use App\Models\StudentPoint;

class BadgeService
{
    /**
     * Memeriksa dan memberikan badge berdasarkan total poin siswa.
     *
     * @param User $studentUser
     * @param int $classId
     * @return void
     */
    public static function checkAndAwardBadges(User $studentUser, $classId)
    {
        $totalPoints = $studentUser->getPoints($classId);

        $badges = Badge::where('criteria_type', 'points')
                      ->where('criteria_value', '<=', $totalPoints)
                      ->get();

        foreach ($badges as $badge) {
            self::awardBadgeIfNotExists($studentUser, $badge, $classId);
        }
    }

    /**
     * Memberikan badge spesifik untuk pengumpulan tugas.
     *
     * @param User $studentUser
     * @param int $classId
     * @param int $assignmentId
     * @return void
     */
    public static function awardAssignmentBadge(User $studentUser, $classId, $assignmentId)
    {
        $badge = Badge::where('criteria_type', 'assignment')
                      ->where('criteria_value', $assignmentId)
                      ->first();

        if ($badge) {
            self::awardBadgeIfNotExists($studentUser, $badge, $classId);
        }
    }

    /**
     * Memberikan badge khusus untuk siswa yang mendapatkan nilai sempurna pada kuis.
     * (METODE YANG BARU DITAMBAHKAN)
     *
     * @param User $studentUser
     * @param int $classId
     * @return void
     */
    public static function awardPerfectQuizBadge(User $studentUser, $classId)
    {
        // Pastikan Anda memiliki badge dengan nama ini di database Anda.
        $perfectScoreBadge = Badge::where('name', 'Nilai Sempurna')->first();

        if ($perfectScoreBadge) {
            self::awardBadgeIfNotExists($studentUser, $perfectScoreBadge, $classId);
        }
    }
    
    /**
     * Memberikan badge khusus untuk siswa yang mengumpulkan tugas sebelum tenggat waktu.
     *
     * @param User $studentUser
     * @param int $classId
     * @return void
     */
    public static function awardEarlySubmissionBadge(User $studentUser, $classId)
    {
        $earlyBirdBadge = Badge::where('name', 'Rajin Pangkal Pandai')->first();

        if ($earlyBirdBadge) {
            self::awardBadgeIfNotExists($studentUser, $earlyBirdBadge, $classId);
        }
    }

    /**
     * Helper untuk memberikan badge jika siswa belum memilikinya di kelas tersebut.
     * (LOGIKA DIPERBAIKI)
     *
     * @param User $studentUser
     * @param Badge $badge
     * @param int $classId
     * @return void
     */
    protected static function awardBadgeIfNotExists(User $studentUser, Badge $badge, $classId)
    {
        // Pastikan user memiliki profil siswa
        if (!$studentUser->student) {
            return;
        }

        // Pengecekan dan penambahan badge dilakukan melalui relasi pada model Student
        $alreadyHasBadge = $studentUser->student->badges()
                                ->where('badge_id', $badge->id)
                                ->wherePivot('class_id', $classId)
                                ->exists();

        if (!$alreadyHasBadge) {
            $studentUser->student->badges()->attach($badge->id, [
                'class_id' => $classId,
                'awarded_at' => now()
            ]);
            
            // Kirim notifikasi atau event
            event(new \App\Events\BadgeAwarded($studentUser, $badge, $classId));
        }
    }
}
