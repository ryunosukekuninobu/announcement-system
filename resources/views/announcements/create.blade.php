<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ作成 - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <header class="bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 shadow-lg">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-white">✉️ お知らせ作成</h1>
            </div>
        </header>

        <main>
            <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
                @if($errors->any())
                    <div class="mb-6 rounded-md bg-red-50 p-4">
                        <ul class="list-disc list-inside text-sm text-red-800">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('announcements.store') }}" method="POST">
                    @csrf

                    <div class="bg-white rounded-xl shadow-lg overflow-hidden p-6 space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">タイトル <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">内容 <span class="text-red-500">*</span></label>
                            <textarea name="content" rows="6" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">{{ old('content') }}</textarea>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">カテゴリ</label>
                                <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="general">一般</option>
                                    <option value="event">イベント</option>
                                    <option value="urgent">緊急</option>
                                    <option value="system">システム</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">重要度</label>
                                <select name="priority" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="normal">通常</option>
                                    <option value="important">重要</option>
                                    <option value="urgent">緊急</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">配信先</label>
                                <select name="delivery_type" id="delivery_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="all">全体配信</option>
                                    <option value="class">クラス配信</option>
                                </select>
                            </div>
                        </div>

                        <div id="class_select_div" style="display: none;">
                            <label class="block text-sm font-bold text-gray-700 mb-2">対象クラス</label>
                            <select name="target_class_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="">クラスを選択</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="publish_now" value="1" checked class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">すぐに公開する</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-4">
                        <a href="{{ route('announcements.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300">
                            キャンセル
                        </a>
                        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-bold hover:shadow-lg">
                            💾 作成
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('delivery_type').addEventListener('change', function() {
            const classDiv = document.getElementById('class_select_div');
            classDiv.style.display = this.value === 'class' ? 'block' : 'none';
        });
    </script>
</body>
</html>
