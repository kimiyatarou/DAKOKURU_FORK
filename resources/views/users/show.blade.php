<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-semibold mb-6">ユーザー詳細</h2>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">社員番号</h3>
                                <p class="mt-1 text-lg">{{ $user->employee_no }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">メールアドレス</h3>
                                <p class="mt-1 text-lg">{{ $user->email }}</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">名前（正式表示）</h3>
                                <p class="mt-1 text-lg">{{ $user->name->ln_jp }} {{ $user->name->fn_jp }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">名前（英語表記）</h3>
                                <p class="mt-1 text-lg">{{ $user->name->fn_en }} {{ $user->name->ln_en }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">名前（ひらがな）</h3>
                                <p class="mt-1 text-lg">{{ $user->name->ln_jp_hira }} {{ $user->name->fn_jp_hira }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">名前（カタカナ）</h3>
                                <p class="mt-1 text-lg">{{ $user->name->ln_jp_kata }} {{ $user->name->fn_jp_kata }}</p>
                            </div>
                        </div>

                        @if ($user->name->oln_jp)
                        <hr class="my-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">旧姓</h3>
                            <p class="mt-1 text-lg">{{ $user->name->oln_jp }}</p>
                        </div>
                        @endif

                        @if ($user->name->mn_jp)
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">ミドルネーム</h3>
                            <p class="mt-1 text-lg">{{ $user->name->mn_jp }}</p>
                        </div>
                        @endif

                        <hr class="my-4">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">入社日</h3>
                                <p class="mt-1 text-lg">{{ $user->joining_date }}</p>
                            </div>
                            @if ($user->retirement_date)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">退社日</h3>
                                <p class="mt-1 text-lg">{{ $user->retirement_date }}</p>
                            </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">登録日時</h3>
                                <p class="mt-1 text-lg">{{ $user->created_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">最終更新日時</h3>
                                <p class="mt-1 text-lg">{{ $user->updated_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex space-x-4">
                        <a href="{{ route('user.edit', $user->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            編集
                        </a>
                        <a href="{{ route('user.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            一覧へ戻る
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
