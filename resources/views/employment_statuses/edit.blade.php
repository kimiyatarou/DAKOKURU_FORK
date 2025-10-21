<x-app-layout>
    <h2>雇用状態編集</h2>

    <form method="POST" action="{{ route('employment_status.update', $employmentStatus->id) }}">
        @csrf
        @method('PATCH')

        <div>
            <label>従業員</label>
            <p>
                @if($employmentStatus->user && $employmentStatus->user->name)
                    {{ $employmentStatus->user->name->ln_jp }} {{ $employmentStatus->user->name->fn_jp }} ({{ $employmentStatus->user->employee_no }})
                @else
                    -
                @endif
            </p>
        </div>

        <div>
            <label>契約開始日</label>
            <p>{{ $employmentStatus->contract_start_date->format('Y年m月d日') }}</p>
        </div>

        <div>
            <label for="contract_end_date">契約終了日</label>
            <input type="date" id="contract_end_date" name="contract_end_date" value="{{ old('contract_end_date', $employmentStatus->contract_end_date ? $employmentStatus->contract_end_date->format('Y-m-d') : '') }}">
            @error('contract_end_date')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="business_start_time">勤務開始時刻 <span style="color:red;">*</span></label>
            <input type="time" id="business_start_time" name="business_start_time" value="{{ old('business_start_time', $employmentStatus->business_start_time) }}" required>
            @error('business_start_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="business_end_time">勤務終了時刻 <span style="color:red;">*</span></label>
            <input type="time" id="business_end_time" name="business_end_time" value="{{ old('business_end_time', $employmentStatus->business_end_time) }}" required>
            @error('business_end_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="coretime_start_time">コアタイム開始時刻</label>
            <input type="time" id="coretime_start_time" name="coretime_start_time" value="{{ old('coretime_start_time', $employmentStatus->coretime_start_time) }}">
            @error('coretime_start_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="coretime_end_time">コアタイム終了時刻</label>
            <input type="time" id="coretime_end_time" name="coretime_end_time" value="{{ old('coretime_end_time', $employmentStatus->coretime_end_time) }}">
            @error('coretime_end_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="night_shift_start_time">夜勤開始時刻</label>
            <input type="time" id="night_shift_start_time" name="night_shift_start_time" value="{{ old('night_shift_start_time', $employmentStatus->night_shift_start_time) }}">
            @error('night_shift_start_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="night_shift_end_time">夜勤終了時刻</label>
            <input type="time" id="night_shift_end_time" name="night_shift_end_time" value="{{ old('night_shift_end_time', $employmentStatus->night_shift_end_time) }}">
            @error('night_shift_end_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="break_minute">休憩時間（分）</label>
            <input type="number" id="break_minute" name="break_minute" value="{{ old('break_minute', $employmentStatus->break_minute) }}" min="0" max="255">
            @error('break_minute')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="holiday_type">休日タイプ <span style="color:red;">*</span></label>
            <select id="holiday_type" name="holiday_type" required>
                <option value="0" {{ old('holiday_type', $employmentStatus->holiday_type) == '0' ? 'selected' : '' }}>週休制</option>
                <option value="1" {{ old('holiday_type', $employmentStatus->holiday_type) == '1' ? 'selected' : '' }}>月休制</option>
            </select>
            @error('holiday_type')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>法定休日 <span style="color:red;">*</span></label>
            <div>
                @php
                    $legalHolidays = old('legal_holiday', $employmentStatus->legal_holiday ?? []);
                @endphp
                <label><input type="checkbox" name="legal_holiday[]" value="0" {{ in_array('0', $legalHolidays) || in_array(0, $legalHolidays) ? 'checked' : '' }}> 日曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="1" {{ in_array('1', $legalHolidays) || in_array(1, $legalHolidays) ? 'checked' : '' }}> 月曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="2" {{ in_array('2', $legalHolidays) || in_array(2, $legalHolidays) ? 'checked' : '' }}> 火曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="3" {{ in_array('3', $legalHolidays) || in_array(3, $legalHolidays) ? 'checked' : '' }}> 水曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="4" {{ in_array('4', $legalHolidays) || in_array(4, $legalHolidays) ? 'checked' : '' }}> 木曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="5" {{ in_array('5', $legalHolidays) || in_array(5, $legalHolidays) ? 'checked' : '' }}> 金曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="6" {{ in_array('6', $legalHolidays) || in_array(6, $legalHolidays) ? 'checked' : '' }}> 土曜日</label>
            </div>
            @error('legal_holiday')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>法定外休日</label>
            <div>
                @php
                    $nonLegalHolidays = old('non_legal_holiday', $employmentStatus->non_legal_holiday ?? []);
                @endphp
                <label><input type="checkbox" name="non_legal_holiday[]" value="0" {{ in_array('0', $nonLegalHolidays) || in_array(0, $nonLegalHolidays) ? 'checked' : '' }}> 日曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="1" {{ in_array('1', $nonLegalHolidays) || in_array(1, $nonLegalHolidays) ? 'checked' : '' }}> 月曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="2" {{ in_array('2', $nonLegalHolidays) || in_array(2, $nonLegalHolidays) ? 'checked' : '' }}> 火曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="3" {{ in_array('3', $nonLegalHolidays) || in_array(3, $nonLegalHolidays) ? 'checked' : '' }}> 水曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="4" {{ in_array('4', $nonLegalHolidays) || in_array(4, $nonLegalHolidays) ? 'checked' : '' }}> 木曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="5" {{ in_array('5', $nonLegalHolidays) || in_array(5, $nonLegalHolidays) ? 'checked' : '' }}> 金曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="6" {{ in_array('6', $nonLegalHolidays) || in_array(6, $nonLegalHolidays) ? 'checked' : '' }}> 土曜日</label>
            </div>
            @error('non_legal_holiday')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="work_deadline_date">勤務締め日 <span style="color:red;">*</span></label>
            <input type="number" id="work_deadline_date" name="work_deadline_date" value="{{ old('work_deadline_date', $employmentStatus->work_deadline_date) }}" min="1" max="31" required>
            @error('work_deadline_date')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="initial_calculation_day_of_week">初期計算曜日 <span style="color:red;">*</span></label>
            <select id="initial_calculation_day_of_week" name="initial_calculation_day_of_week" required>
                <option value="0" {{ old('initial_calculation_day_of_week', $employmentStatus->initial_calculation_day_of_week) == '0' ? 'selected' : '' }}>日曜日</option>
                <option value="1" {{ old('initial_calculation_day_of_week', $employmentStatus->initial_calculation_day_of_week) == '1' ? 'selected' : '' }}>月曜日</option>
                <option value="2" {{ old('initial_calculation_day_of_week', $employmentStatus->initial_calculation_day_of_week) == '2' ? 'selected' : '' }}>火曜日</option>
                <option value="3" {{ old('initial_calculation_day_of_week', $employmentStatus->initial_calculation_day_of_week) == '3' ? 'selected' : '' }}>水曜日</option>
                <option value="4" {{ old('initial_calculation_day_of_week', $employmentStatus->initial_calculation_day_of_week) == '4' ? 'selected' : '' }}>木曜日</option>
                <option value="5" {{ old('initial_calculation_day_of_week', $employmentStatus->initial_calculation_day_of_week) == '5' ? 'selected' : '' }}>金曜日</option>
                <option value="6" {{ old('initial_calculation_day_of_week', $employmentStatus->initial_calculation_day_of_week) == '6' ? 'selected' : '' }}>土曜日</option>
            </select>
            @error('initial_calculation_day_of_week')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="initial_calculation_month">初期計算月 <span style="color:red;">*</span></label>
            <input type="number" id="initial_calculation_month" name="initial_calculation_month" value="{{ old('initial_calculation_month', $employmentStatus->initial_calculation_month) }}" min="1" max="12" required>
            @error('initial_calculation_month')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="initial_calculation_day">初期計算日 <span style="color:red;">*</span></label>
            <input type="number" id="initial_calculation_day" name="initial_calculation_day" value="{{ old('initial_calculation_day', $employmentStatus->initial_calculation_day) }}" min="1" max="31" required>
            @error('initial_calculation_day')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="overtime_calculation_day">残業計算日 <span style="color:red;">*</span></label>
            <input type="number" id="overtime_calculation_day" name="overtime_calculation_day" value="{{ old('overtime_calculation_day', $employmentStatus->overtime_calculation_day) }}" min="1" max="31" required>
            @error('overtime_calculation_day')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="overtime_calculation_month">残業計算月 <span style="color:red;">*</span></label>
            <input type="number" id="overtime_calculation_month" name="overtime_calculation_month" value="{{ old('overtime_calculation_month', $employmentStatus->overtime_calculation_month) }}" min="1" max="12" required>
            @error('overtime_calculation_month')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="counted_unfilled_overtime">未充当残業カウント <span style="color:red;">*</span></label>
            <select id="counted_unfilled_overtime" name="counted_unfilled_overtime" required>
                <option value="0" {{ old('counted_unfilled_overtime', $employmentStatus->counted_unfilled_overtime) == '0' ? 'selected' : '' }}>カウントしない</option>
                <option value="1" {{ old('counted_unfilled_overtime', $employmentStatus->counted_unfilled_overtime) == '1' ? 'selected' : '' }}>カウントする</option>
            </select>
            @error('counted_unfilled_overtime')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="flex_type">フレックスタイプ <span style="color:red;">*</span></label>
            <select id="flex_type" name="flex_type" required>
                <option value="0" {{ old('flex_type', $employmentStatus->flex_type) == '0' ? 'selected' : '' }}>通常勤務</option>
                <option value="1" {{ old('flex_type', $employmentStatus->flex_type) == '1' ? 'selected' : '' }}>フレックス</option>
            </select>
            @error('flex_type')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <button type="submit">更新</button>
            <a href="{{ route('employment_status.index') }}">キャンセル</a>
        </div>
    </form>
</x-app-layout>
