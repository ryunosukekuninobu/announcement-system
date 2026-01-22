<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <header class="bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 shadow-lg">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-white">📬 お知らせ</h1>
                        @if($unreadCount > 0)
                            <p class="mt-1 text-sm text-white">未読: <span class="font-bold">{{ $unreadCount }}件</span></p>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('tenant.dashboard') }}" class="text-sm bg-white text-purple-700 hover:bg-purple-50 px-4 py-2 rounded-lg font-bold transition-all">
                            ← ダッシュボード
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main>
            <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                <div class="space-y-4">
                    @forelse($announcements as $announcement)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                            <a href="{{ route('announcements.user.show', $announcement) }}" class="block p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            @php
                                                $recipient = $announcement->recipients->first();
                                                $isUnread = !$recipient || !$recipient->read_at;
                                            @endphp
                                            @if($isUnread)
                                                <span class="px-2 py-1 text-xs font-bold bg-red-100 text-red-800 rounded">未読</span>
                                            @endif
                                            <span class="px-2 py-1 text-xs rounded
                                                {{ $announcement->priority === 'urgent' ? 'bg-red-100 text-red-800' :
                                                   ($announcement->priority === 'important' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                                {{ $announcement->priority_display }}
                                            </span>
                                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                                                {{ $announcement->category_display }}
                                            </span>
                                        </div>

                                        <h2 class="text-xl font-bold text-gray-900 {{ $isUnread ? 'font-extrabold' : '' }}">
                                            {{ $announcement->title }}
                                        </h2>

                                        <p class="mt-2 text-gray-600 line-clamp-2">
                                            {{ Str::limit($announcement->content, 150) }}
                                        </p>

                                        <div class="mt-4 text-sm text-gray-500">
                                            <span>{{ $announcement->author->name }}</span>
                                            <span class="mx-2">•</span>
                                            <span>{{ $announcement->published_at->format('Y年m月d日 H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                            <p class="text-gray-500">お知らせはありません</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</body>
</html>
