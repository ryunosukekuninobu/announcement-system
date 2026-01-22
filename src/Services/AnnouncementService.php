<?php

namespace Calema\AnnouncementSystem\Services;

use Calema\AnnouncementSystem\Models\Announcement;
use Calema\AnnouncementSystem\Models\AnnouncementRecipient;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnnouncementService
{
    /**
     * Create and deliver announcement
     */
    public function createAndDeliver(array $data, array $recipientIds = []): Announcement
    {
        DB::beginTransaction();

        try {
            // Create announcement
            $announcement = Announcement::create($data);

            // Determine recipients based on delivery type
            $recipients = $this->determineRecipients($announcement, $recipientIds);

            // Create recipient records
            $this->createRecipientRecords($announcement, $recipients);

            DB::commit();

            return $announcement;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Determine recipients based on delivery type
     */
    protected function determineRecipients(Announcement $announcement, array $manualRecipientIds = []): Collection
    {
        switch ($announcement->delivery_type) {
            case 'all':
                // All users in the tenant
                return \App\Models\User::where('tenant_id', $announcement->tenant_id)
                    ->where('is_active', true)
                    ->pluck('id');

            case 'class':
                // All students and guardians in the specified class
                if (!$announcement->target_class_id) {
                    throw new \Exception('target_class_id is required for class delivery');
                }

                // Get students in the class
                $studentIds = DB::table('class_students')
                    ->where('class_course_id', $announcement->target_class_id)
                    ->pluck('student_id');

                // Get guardians of these students
                $guardianIds = DB::table('student_guardians')
                    ->whereIn('student_id', $studentIds)
                    ->pluck('guardian_id');

                // Combine students and guardians
                return $studentIds->merge($guardianIds)->unique();

            case 'individual':
                // Manually specified recipients
                return collect($manualRecipientIds);

            default:
                throw new \Exception('Invalid delivery type: ' . $announcement->delivery_type);
        }
    }

    /**
     * Create recipient records
     */
    protected function createRecipientRecords(Announcement $announcement, Collection $userIds): void
    {
        $records = $userIds->map(function ($userId) use ($announcement) {
            return [
                'announcement_id' => $announcement->id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        if (!empty($records)) {
            AnnouncementRecipient::insert($records);
        }
    }

    /**
     * Mark announcement as read for a user
     */
    public function markAsRead(Announcement $announcement, int $userId): void
    {
        AnnouncementRecipient::where('announcement_id', $announcement->id)
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Mark announcement as unread for a user
     */
    public function markAsUnread(Announcement $announcement, int $userId): void
    {
        AnnouncementRecipient::where('announcement_id', $announcement->id)
            ->where('user_id', $userId)
            ->update(['read_at' => null]);
    }

    /**
     * Get user's announcements with unread status
     */
    public function getUserAnnouncements(int $userId, int $tenantId, array $filters = []): Collection
    {
        $query = Announcement::forTenant($tenantId)
            ->published()
            ->forUser($userId)
            ->with(['author', 'recipients' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->orderBy('published_at', 'desc');

        // Apply filters
        if (isset($filters['unread_only']) && $filters['unread_only']) {
            $query->unreadByUser($userId);
        }

        if (isset($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        if (isset($filters['priority'])) {
            $query->byPriority($filters['priority']);
        }

        return $query->get();
    }

    /**
     * Get unread count for a user
     */
    public function getUnreadCount(int $userId, int $tenantId): int
    {
        return Announcement::forTenant($tenantId)
            ->published()
            ->unreadByUser($userId)
            ->count();
    }

    /**
     * Publish announcement
     */
    public function publish(Announcement $announcement): void
    {
        $announcement->update([
            'is_published' => true,
            'published_at' => $announcement->published_at ?? now(),
        ]);
    }

    /**
     * Unpublish announcement
     */
    public function unpublish(Announcement $announcement): void
    {
        $announcement->update([
            'is_published' => false,
        ]);
    }

    /**
     * Delete announcement and its recipients
     */
    public function deleteAnnouncement(Announcement $announcement): void
    {
        DB::beginTransaction();

        try {
            // Delete recipients
            $announcement->recipients()->delete();

            // Delete announcement
            $announcement->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
