<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $announcement->title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <header class="bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 shadow-lg">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('announcements.user.index') }}" class="text-sm text-white hover:text-white/80">
                    ← お知らせ一覧に戻る
                </a>
            </div>
        </header>

        <main>
            <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="p-8">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="px-3 py-1 text-sm rounded
                                {{ $announcement->priority === 'urgent' ? 'bg-red-100 text-red-800' :
                                   ($announcement->priority === 'important' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $announcement->priority_display }}
                            </span>
                            <span class="px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded">
                                {{ $announcement->category_display }}
                            </span>
                        </div>

                        <h1 class="text-3xl font-bold text-gray-900 mb-4">
                            {{ $announcement->title }}
                        </h1>

                        <div class="border-t border-b border-gray-200 py-4 mb-6">
                            <div class="flex items-center text-sm text-gray-600">
                                <span>{{ $announcement->author->name }}</span>
                                <span class="mx-3">•</span>
                                <span>{{ $announcement->published_at->format('Y年m月d日 H:i') }}</span>
                            </div>
                        </div>

                        <div class="prose max-w-none">
                            <p class="text-gray-700 whitespace-pre-line text-lg leading-relaxed">
                                {{ $announcement->content }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
