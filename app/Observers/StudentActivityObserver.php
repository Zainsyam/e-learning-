<?php

namespace App\Observers;

use App\Models\StudentPoint;
use App\Models\User;

class StudentActivityObserver
{
    public function createdAssignmentSubmission(User $user, $classId, $points)
    {
        $pointRecord = $user->getPoints($classId);
        $pointRecord->increment('points', $points);
        $pointRecord->update([
            'level' => StudentPoint::calculateLevel($pointRecord->points)
        ]);
    }

    public function createdQuizSubmission(User $user, $classId, $score)
    {
        $points = $score * 2; // Konversi nilai ke poin
        $this->createdAssignmentSubmission($user, $classId, $points);
    }

    public function createdDiscussion(User $user, $classId)
    {
        $this->createdAssignmentSubmission($user, $classId, 10);
    }

    public function createdReply(User $user, $classId)
    {
        $this->createdAssignmentSubmission($user, $classId, 5);
    }
}