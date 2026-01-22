<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $announcement->title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <header class="bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 shadow-lg">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <h1 class="text-3xl font-bold text-white">お知らせ詳細</h1>
                    <a href="{{ route('announcements.index') }}" class="text-sm bg-white text-purple-700 hover:bg-purple-50 px-4 py-2 rounded-lg font-bold transition-all">
                        ← 一覧に戻る
                    </a>
                </div>
            </div>
        </header>

        <main>
            <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="mb-6 rounded-md bg-green-50 p-4">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="p-8">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="px-3 py-1 text-sm rounded
                                {{ $announcement->priority === 'urgent' ? 'bg-red-100 text-red-800' :
                                   ($announcement->priority === 'important' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $announcement->priority_display }}
                            </span>
                            <span class="px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded">
                                {{ $announcement->category_display }}
                            </span>
                            <span class="px-3 py-1 text-sm bg-purple-100 text-purple-800 rounded">
                                {{ $announcement->delivery_type_display }}
                            </span>
                            @if(!$announcement->is_published)
                                <span class="px-3 py-1 text-sm bg-gray-100 text-gray-800 rounded">
                                    未公開
                                </span>
                            @endif
                        </div>

                        <h1 class="text-3xl font-bold text-gray-900 mb-4">
                            {{ $announcement->title }}
                        </h1>

                        <div class="border-t border-b border-gray-200 py-4 mb-6">
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">作成者:</span>
                                    <span class="font-medium">{{ $announcement->author->name }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">公開日:</span>
                                    <span class="font-medium">{{ $announcement->published_at?->format('Y年m月d日 H:i') ?? '未公開' }}</span>
                                </div>
                                @if($announcement->target_class_id)
                                    <div>
                                        <span class="text-gray-500">対象クラス:</span>
                                        <span class="font-medium">{{ $announcement->targetClass->name }}</span>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-gray-500">配信数:</span>
                                    <span class="font-medium">{{ $announcement->recipient_count }}名</span>
                                </div>
                            </div>
                        </div>

                        <div class="prose max-w-none mb-8">
                            <p class="text-gray-700 whitespace-pre-line text-lg leading-relaxed">
                                {{ $announcement->content }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="font-bold text-gray-900 mb-2">既読状況</h3>
                            <div class="flex items-center gap-4">
                                <div>
                                    <span class="text-2xl font-bold text-green-600">{{ $announcement->read_count }}</span>
                                    <span class="text-sm text-gray-600">/ {{ $announcement->recipient_count }}名</span>
                                </div>
                                <div>
                                    <span class="text-2xl font-bold text-blue-600">{{ $announcement->read_percentage }}%</span>
                                    <span class="text-sm text-gray-600">既読率</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-between items-center">
                    <div class="space-x-4">
                        @if(!$announcement->is_published)
                            <form method="POST" action="{{ route('announcements.publish', $announcement) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg font-bold hover:shadow-lg">
                                    📤 公開する
                                </button>
                            </form>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="inline"
                        onsubmit="return confirm('このお知らせを削除してもよろしいですか？');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700">
                            🗑️ 削除
                        </button>
                    </form>
                </div>

                <!-- Recipients List -->
                @if($announcement->recipients->isNotEmpty())
                    <div class="mt-8 bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-xl font-bold text-gray-900">配信先一覧</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">名前</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">メールアドレス</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">既読状況</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">既読日時</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($announcement->recipients as $recipient)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $recipient->user->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $recipient->user->email }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($recipient->read_at)
                                                    <span class="px-2 py-1 rounded-full bg-green-100 text-green-800">既読</span>
                                                @else
                                                    <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-800">未読</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $recipient->read_at?->format('Y/m/d H:i') ?? '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
