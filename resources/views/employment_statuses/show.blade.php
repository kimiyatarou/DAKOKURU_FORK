<x-app-layout>
    <h2>雇用状態詳細</h2>

    <div>
        <h3>従業員情報</h3>
        <p>
            <strong>従業員名:</strong>
            @if($employmentStatus->user && $employmentStatus->user->name)
                {{ $employmentStatus->user->name->ln_jp }} {{ $employmentStatus->user->name->fn_jp }}
            @else
                -
            @endif
        </p>
        <p><strong>社員番号:</strong> {{ $employmentStatus->user->employee_no ?? '-' }}</p>
        <p><strong>メールアドレス:</strong> {{ $employmentStatus->user->email ?? '-' }}</p>

        <h3>契約情報</h3>
        <p><strong>契約開始日:</strong> {{ $employmentStatus->contract_start_date->format('Y年m月d日') }}</p>
        <p><strong>契約終了日:</strong> {{ $employmentStatus->contract_end_date ? $employmentStatus->contract_end_date->format('Y年m月d日') : '無期限' }}</p>

        <h3>勤務時間</h3>
        <p><strong>勤務開始時刻:</strong> {{ $employmentStatus->business_start_time }}</p>
        <p><strong>勤務終了時刻:</strong> {{ $employmentStatus->business_end_time }}</p>
        <p><strong>コアタイム開始時刻:</strong> {{ $employmentStatus->coretime_start_time ?? '-' }}</p>
        <p><strong>コアタイム終了時刻:</strong> {{ $employmentStatus->coretime_end_time ?? '-' }}</p>
        <p><strong>夜勤開始時刻:</strong> {{ $employmentStatus->night_shift_start_time ?? '-' }}</p>
        <p><strong>夜勤終了時刻:</strong> {{ $employmentStatus->night_shift_end_time ?? '-' }}</p>
        <p><strong>休憩時間:</strong> {{ $employmentStatus->break_minute ?? 0 }} 分</p>

        <h3>休日設定</h3>
        <p><strong>休日タイプ:</strong> {{ $employmentStatus->holiday_type == 0 ? '週休制' : '月休制' }}</p>
        <p><strong>法定休日:</strong>
            @if($employmentStatus->legal_holiday && is_array($employmentStatus->legal_holiday))
                @php
                    $days = ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日'];
                    $legalDays = array_map(fn($day) => $days[$day] ?? '', $employmentStatus->legal_holiday);
                @endphp
                {{ implode(', ', $legalDays) }}
            @else
                -
            @endif
        </p>
        <p><strong>法定外休日:</strong>
            @if($employmentStatus->non_legal_holiday && is_array($employmentStatus->non_legal_holiday))
                @php
                    $days = ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日'];
                    $nonLegalDays = array_map(fn($day) => $days[$day] ?? '', $employmentStatus->non_legal_holiday);
                @endphp
                {{ implode(', ', $nonLegalDays) }}
            @else
                -
            @endif
        </p>

        <h3>計算設定</h3>
        <p><strong>勤務締め日:</strong> {{ $employmentStatus->work_deadline_date }} 日</p>
        <p><strong>初期計算曜日:</strong>
            @php
                $days = ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日'];
            @endphp
            {{ $days[$employmentStatus->initial_calculation_day_of_week] ?? '-' }}
        </p>
        <p><strong>初期計算月:</strong> {{ $employmentStatus->initial_calculation_month }} 月</p>
        <p><strong>初期計算日:</strong> {{ $employmentStatus->initial_calculation_day }} 日</p>
        <p><strong>残業計算日:</strong> {{ $employmentStatus->overtime_calculation_day }} 日</p>
        <p><strong>残業計算月:</strong> {{ $employmentStatus->overtime_calculation_month }} 月</p>
        <p><strong>未充当残業カウント:</strong> {{ $employmentStatus->counted_unfilled_overtime == 0 ? 'カウントしない' : 'カウントする' }}</p>
        <p><strong>フレックスタイプ:</strong> {{ $employmentStatus->flex_type == 0 ? '通常勤務' : 'フレックス' }}</p>

        <h3>システム情報</h3>
        <p><strong>作成日時:</strong> {{ $employmentStatus->created_at->format('Y年m月d日 H:i:s') }}</p>
        <p><strong>更新日時:</strong> {{ $employmentStatus->updated_at ? $employmentStatus->updated_at->format('Y年m月d日 H:i:s') : '-' }}</p>

        <div>
            <a href="{{ route('employment_status.edit', $employmentStatus->id) }}">編集</a>
            <a href="{{ route('employment_status.index') }}">一覧に戻る</a>
            <form method="POST" action="{{ route('employment_status.destroy', $employmentStatus->id) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
            </form>
        </div>
    </div>
</x-app-layout>
