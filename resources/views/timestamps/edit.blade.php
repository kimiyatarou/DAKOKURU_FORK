<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('打刻の編集') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('timestamp.update', $timestamp) }}">
                        @csrf
                        @method('PATCH')

                        <!-- Date -->
                        <div class="mt-4">
                            <x-input-label for="date" :value="__('日付')" />
                            <x-text-input id="date" class="block mt-1 w-full" type="date" name="date" :value="old('date', $timestamp->date)" required />
                            <x-input-error :messages="$errors->get('date')" class="mt-2" />
                        </div>

                        <!-- Time -->
                        <div class="mt-4">
                            <x-input-label for="time" :value="__('時刻')" />
                            <x-text-input id="time" class="block mt-1 w-full" type="time" name="time" :value="old('time', \Carbon\Carbon::parse($timestamp->time)->format('H:i'))" step="1" required />
                            <x-input-error :messages="$errors->get('time')" class="mt-2" />
                        </div>

                        <!-- Type -->
                        <div class="mt-4">
                            <x-input-label for="type" :value="__('種別')" />
                            <select id="type" name="type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="1" @if(old('type', $timestamp->type) == 1) selected @endif>出勤</option>
                                <option value="2" @if(old('type', $timestamp->type) == 2) selected @endif>休憩開始</option>
                                <option value="3" @if(old('type', 'timestamp->type') == 3) selected @endif>休憩終了</option>
                                <option value="4" @if(old('type', $timestamp->type) == 4) selected @endif>退勤</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>

                        <!-- Work Place -->
                        <div class="mt-4">
                            <x-input-label for="work_place_id" :value="__('勤務場所')" />
                            <select id="work_place_id" name="work_place_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @foreach($workPlaces as $place)
                                    <option value="{{ $place->id }}" @if(old('work_place_id', $timestamp->work_place_id) == $place->id) selected @endif>{{ $place->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('work_place_id')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('更新') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
