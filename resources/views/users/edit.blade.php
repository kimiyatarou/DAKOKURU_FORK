<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-semibold mb-6">ユーザー編集</h2>

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.update', $user->id) }}">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-6">
                            <!-- 基本情報 -->
                            <div class="border-b pb-4">
                                <h3 class="text-lg font-medium mb-4">基本情報</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="employee_no" class="block text-sm font-medium text-gray-700">社員番号<span class="text-red-500">*</span></label>
                                        <input id="employee_no" type="text" name="employee_no" value="{{ old('employee_no', $user->employee_no) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('employee_no')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">メールアドレス<span class="text-red-500">*</span></label>
                                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('email')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label for="password" class="block text-sm font-medium text-gray-700">パスワード（変更する場合のみ入力）</label>
                                        <input id="password" type="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <p class="text-xs text-gray-500 mt-1">空欄の場合は現在のパスワードを保持します</p>
                                        @error('password')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label for="joining_date" class="block text-sm font-medium text-gray-700">入社日<span class="text-red-500">*</span></label>
                                        <input id="joining_date" type="date" name="joining_date" value="{{ old('joining_date', $user->joining_date) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('joining_date')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="retirement_date" class="block text-sm font-medium text-gray-700">退社日</label>
                                        <input id="retirement_date" type="date" name="retirement_date" value="{{ old('retirement_date', $user->retirement_date) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('retirement_date')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- 名前情報（日本語） -->
                            <div class="border-b pb-4">
                                <h3 class="text-lg font-medium mb-4">名前情報（日本語）</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="fn_jp" class="block text-sm font-medium text-gray-700">名前（正式表示）<span class="text-red-500">*</span></label>
                                        <input id="fn_jp" type="text" name="fn_jp" value="{{ old('fn_jp', $user->name->fn_jp) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('fn_jp')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="ln_jp" class="block text-sm font-medium text-gray-700">姓（正式表示）<span class="text-red-500">*</span></label>
                                        <input id="ln_jp" type="text" name="ln_jp" value="{{ old('ln_jp', $user->name->ln_jp) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('ln_jp')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label for="fn_jp_hira" class="block text-sm font-medium text-gray-700">名前（ひらがな）<span class="text-red-500">*</span></label>
                                        <input id="fn_jp_hira" type="text" name="fn_jp_hira" value="{{ old('fn_jp_hira', $user->name->fn_jp_hira) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('fn_jp_hira')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="ln_jp_hira" class="block text-sm font-medium text-gray-700">姓（ひらがな）<span class="text-red-500">*</span></label>
                                        <input id="ln_jp_hira" type="text" name="ln_jp_hira" value="{{ old('ln_jp_hira', $user->name->ln_jp_hira) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('ln_jp_hira')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label for="fn_jp_kata" class="block text-sm font-medium text-gray-700">名前（カタカナ）<span class="text-red-500">*</span></label>
                                        <input id="fn_jp_kata" type="text" name="fn_jp_kata" value="{{ old('fn_jp_kata', $user->name->fn_jp_kata) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('fn_jp_kata')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="ln_jp_kata" class="block text-sm font-medium text-gray-700">姓（カタカナ）<span class="text-red-500">*</span></label>
                                        <input id="ln_jp_kata" type="text" name="ln_jp_kata" value="{{ old('ln_jp_kata', $user->name->ln_jp_kata) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('ln_jp_kata')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- 名前情報（英語） -->
                            <div class="border-b pb-4">
                                <h3 class="text-lg font-medium mb-4">名前情報（英語）</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="fn_en" class="block text-sm font-medium text-gray-700">名前（英語）<span class="text-red-500">*</span></label>
                                        <input id="fn_en" type="text" name="fn_en" value="{{ old('fn_en', $user->name->fn_en) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('fn_en')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="ln_en" class="block text-sm font-medium text-gray-700">姓（英語）<span class="text-red-500">*</span></label>
                                        <input id="ln_en" type="text" name="ln_en" value="{{ old('ln_en', $user->name->ln_en) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        @error('ln_en')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <label for="display_first_name" class="inline-flex items-center">
                                        <input id="display_first_name" type="checkbox" name="display_first_name" value="true" {{ old('display_first_name', $user->name->english_notation) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span class="ml-2 text-sm text-gray-700">ファーストネームを先に表示</span>
                                    </label>
                                </div>
                            </div>

                            <!-- 旧姓情報 -->
                            <div class="border-b pb-4">
                                <h3 class="text-lg font-medium mb-4">旧姓情報（任意）</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="oln_jp" class="block text-sm font-medium text-gray-700">旧姓（正式表示）</label>
                                        <input id="oln_jp" type="text" name="oln_jp" value="{{ old('oln_jp', $user->name->oln_jp) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label for="oln_en" class="block text-sm font-medium text-gray-700">旧姓（英語）</label>
                                        <input id="oln_en" type="text" name="oln_en" value="{{ old('oln_en', $user->name->oln_en) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label for="oln_jp_hira" class="block text-sm font-medium text-gray-700">旧姓（ひらがな）</label>
                                        <input id="oln_jp_hira" type="text" name="oln_jp_hira" value="{{ old('oln_jp_hira', $user->name->oln_jp_hira) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label for="oln_jp_kata" class="block text-sm font-medium text-gray-700">旧姓（カタカナ）</label>
                                        <input id="oln_jp_kata" type="text" name="oln_jp_kata" value="{{ old('oln_jp_kata', $user->name->oln_jp_kata) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>
                            </div>

                            <!-- ミドルネーム情報 -->
                            <div class="pb-4">
                                <h3 class="text-lg font-medium mb-4">ミドルネーム情報（任意）</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="mn_jp" class="block text-sm font-medium text-gray-700">ミドルネーム（正式表示）</label>
                                        <input id="mn_jp" type="text" name="mn_jp" value="{{ old('mn_jp', $user->name->mn_jp) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label for="mn_en" class="block text-sm font-medium text-gray-700">ミドルネーム（英語）</label>
                                        <input id="mn_en" type="text" name="mn_en" value="{{ old('mn_en', $user->name->mn_en) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label for="mn_jp_hira" class="block text-sm font-medium text-gray-700">ミドルネーム（ひらがな）</label>
                                        <input id="mn_jp_hira" type="text" name="mn_jp_hira" value="{{ old('mn_jp_hira', $user->name->mn_jp_hira) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>

                                    <div>
                                        <label for="mn_jp_kata" class="block text-sm font-medium text-gray-700">ミドルネーム（カタカナ）</label>
                                        <input id="mn_jp_kata" type="text" name="mn_jp_kata" value="{{ old('mn_jp_kata', $user->name->mn_jp_kata) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>
                            </div>

                            <!-- ボタン -->
                            <div class="flex space-x-4 pt-4">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    更新
                                </button>
                                <a href="{{ route('user.show', $user->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    キャンセル
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
