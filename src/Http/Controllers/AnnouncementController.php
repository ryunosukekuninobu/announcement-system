<?php

namespace Calema\AnnouncementSystem\Http\Controllers;

use App\Http\Controllers\Controller;
use Calema\AnnouncementSystem\Models\Announcement;
use Calema\AnnouncementSystem\Services\AnnouncementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function __construct(
        protected AnnouncementService $announcementService
    ) {}

    /**
     * Display a listing of announcements
     */
    public function index(): View
    {
        $tenantId = auth()->user()->tenant_id;

        $announcements = Announcement::forTenant($tenantId)
            ->with(['author', 'targetClass'])
            ->latest()
            ->paginate(20);

        return view('announcement-system::announcements.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new announcement
     */
    public function create(): View
    {
        $classes = \Calema\ClassManagement\Models\ClassCourse::forTenant(auth()->user()->tenant_id)
            ->active()
            ->get();

        return view('announcement-system::announcements.create', compact('classes'));
    }

    /**
     * Store a newly created announcement
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:general,event,urgent,system',
            'priority' => 'required|in:normal,important,urgent',
            'delivery_type' => 'required|in:all,class,individual',
            'target_class_id' => 'required_if:delivery_type,class|nullable|exists:class_courses,id',
            'recipient_ids' => 'required_if:delivery_type,individual|nullable|array',
            'recipient_ids.*' => 'exists:users,id',
            'publish_now' => 'nullable|boolean',
        ]);

        $tenantId = auth()->user()->tenant_id;

        try {
            $data = [
                'tenant_id' => $tenantId,
                'author_id' => auth()->id(),
                'title' => $validated['title'],
                'content' => $validated['content'],
                'category' => $validated['category'],
                'priority' => $validated['priority'],
                'delivery_type' => $validated['delivery_type'],
                'target_class_id' => $validated['target_class_id'] ?? null,
                'is_published' => $validated['publish_now'] ?? false,
                'published_at' => ($validated['publish_now'] ?? false) ? now() : null,
            ];

            $recipientIds = $validated['recipient_ids'] ?? [];

            $announcement = $this->announcementService->createAndDeliver($data, $recipientIds);

            return redirect()
                ->route('announcements.index')
                ->with('success', 'お知らせを作成しました');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'お知らせの作成に失敗しました: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified announcement
     */
    public function show(Announcement $announcement): View
    {
        $announcement->load([
            'author',
            'targetClass',
            'recipients' => function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->whereDoesntHave('roles', function ($roleQuery) {
                        $roleQuery->whereIn('name', ['company_admin', 'system_admin']);
                    });
                })->with('user');
            }
        ]);

        return view('announcement-system::announcements.show', compact('announcement'));
    }

    /**
     * Remove the specified announcement
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        try {
            $this->announcementService->deleteAnnouncement($announcement);

            return redirect()
                ->route('announcements.index')
                ->with('success', 'お知らせを削除しました');
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'お知らせの削除に失敗しました: ' . $e->getMessage()]);
        }
    }

    /**
     * Publish announcement
     */
    public function publish(Announcement $announcement): RedirectResponse
    {
        $this->announcementService->publish($announcement);

        return back()->with('success', 'お知らせを公開しました');
    }
}
