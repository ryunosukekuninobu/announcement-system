<?php

namespace Calema\AnnouncementSystem\Http\Controllers;

use App\Http\Controllers\Controller;
use Calema\AnnouncementSystem\Models\Announcement;
use Calema\AnnouncementSystem\Services\AnnouncementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAnnouncementController extends Controller
{
    public function __construct(
        protected AnnouncementService $announcementService
    ) {}

    /**
     * Display user's announcements
     */
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $tenantId = auth()->user()->tenant_id;

        $filters = [
            'unread_only' => $request->get('unread_only', false),
            'category' => $request->get('category'),
            'priority' => $request->get('priority'),
        ];

        $announcements = $this->announcementService->getUserAnnouncements($userId, $tenantId, $filters);
        $unreadCount = $this->announcementService->getUnreadCount($userId, $tenantId);

        return view('announcement-system::user.index', compact('announcements', 'unreadCount'));
    }

    /**
     * Display the specified announcement
     */
    public function show(Announcement $announcement): View
    {
        $userId = auth()->id();

        // Mark as read
        $this->announcementService->markAsRead($announcement, $userId);

        $announcement->load(['author', 'targetClass']);

        return view('announcement-system::user.show', compact('announcement'));
    }

    /**
     * Mark announcement as read
     */
    public function markAsRead(Announcement $announcement): JsonResponse
    {
        $this->announcementService->markAsRead($announcement, auth()->id());

        return response()->json(['message' => '既読にしました']);
    }

    /**
     * Get unread count
     */
    public function unreadCount(): JsonResponse
    {
        $count = $this->announcementService->getUnreadCount(auth()->id(), auth()->user()->tenant_id);

        return response()->json(['count' => $count]);
    }
}
