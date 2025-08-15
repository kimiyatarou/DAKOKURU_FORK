<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            打刻承認 - {{ $user->name->ln_jp }} {{ $user->name->fn_jp }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <!-- Month Navigation -->
                    <div class="flex justify-between items-center mb-4">
                        <form method="GET" action="{{ route('approvals.show', $user) }}">
                            <input type="hidden" name="period" value="{{ (new DateTime($period))->modify('-1 month')->format('Y-m') }}">
                            <button type="submit" name="to_last_month" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">&lt; 前の月</button>
                        </form>
                        <div class="text-lg font-bold">{{ (new DateTime($period))->format('Y年 n月') }}</div>
                        <form method="GET" action="{{ route('approvals.show', $user) }}">
                            <input type="hidden" name="period" value="{{ (new DateTime($period))->modify('+1 month')->format('Y-m') }}">
                            <button type="submit" name="to_next_month" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">&gt; 次の月</button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('approvals.update', $user) }}">
                        @csrf
                        @method('PATCH')

                        <div class="text-right mb-4">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-opacity-75">
                                選択した打刻を承認
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">承認</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">日付</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">出勤</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">休憩開始</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">休憩終了</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">退勤</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">勤務場所</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @if ($dailyTimestampByUser)
                                        @foreach ($targetDays as $date)
                                            @php
                                                $dailyData = $dailyTimestampByUser['daily_timestamp'][$date] ?? [];
                                                $checkin = $dailyData[1] ?? null;
                                                $breakStart = $dailyData[2] ?? null;
                                                $breakEnd = $dailyData[3] ?? null;
                                                $checkout = $dailyData[4] ?? null;
                                            @endphp
                                            <tr>
                                                <td class="px-2 py-4 whitespace-nowrap">
                                                    @if ($checkin && !$checkin['approved'])
                                                        <input type="checkbox" name="approved_timestamps[]" value="{{ $checkin['id'] }}" class="rounded">
                                                    @elseif($checkin)
                                                        <span class="text-green-500">✔</span>
                                                    @endif
                                                </td>
                                                <td class="px-2 py-4 whitespace-nowrap text-sm">{{ (new DateTime($date))->format('m/d(D)') }}</td>
                                                <td class="px-2 py-4 whitespace-nowrap text-sm">{{ $checkin ? (new DateTime($checkin['time']))->format('H:i') : '-' }}</td>
                                                <td class="px-2 py-4 whitespace-nowrap text-sm">{{ $breakStart ? (new DateTime($breakStart['time']))->format('H:i') : '-' }}</td>
                                                <td class="px-2 py-4 whitespace-nowrap text-sm">{{ $breakEnd ? (new DateTime($breakEnd['time']))->format('H:i') : '-' }}</td>
                                                <td class="px-2 py-4 whitespace-nowrap text-sm">{{ $checkout ? (new DateTime($checkout['time']))->format('H:i') : '-' }}</td>
                                                <td class="px-2 py-4 whitespace-nowrap text-sm">{{ $checkin['work_place_name'] ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                                この月の打刻データはありません。
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
