<x-app-layout>
    <h2>雇用状態新規登録</h2>

    <form method="POST" action="{{ route('employment_status.store') }}">
        @csrf

        <div>
            <label for="user_id">従業員 <span style="color:red;">*</span></label>
            <select id="user_id" name="user_id" required>
                <option value="">選択してください</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        @if($user->name)
                            {{ $user->name->ln_jp }} {{ $user->name->fn_jp }} ({{ $user->employee_no }})
                        @else
                            {{ $user->email }} ({{ $user->employee_no }})
                        @endif
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="contract_start_date">契約開始日 <span style="color:red;">*</span></label>
            <input type="date" id="contract_start_date" name="contract_start_date" value="{{ old('contract_start_date') }}" required>
            @error('contract_start_date')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="contract_end_date">契約終了日</label>
            <input type="date" id="contract_end_date" name="contract_end_date" value="{{ old('contract_end_date') }}">
            @error('contract_end_date')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="business_start_time">勤務開始時刻 <span style="color:red;">*</span></label>
            <input type="time" id="business_start_time" name="business_start_time" value="{{ old('business_start_time', '09:00') }}" required>
            @error('business_start_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="business_end_time">勤務終了時刻 <span style="color:red;">*</span></label>
            <input type="time" id="business_end_time" name="business_end_time" value="{{ old('business_end_time', '18:00') }}" required>
            @error('business_end_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="coretime_start_time">コアタイム開始時刻</label>
            <input type="time" id="coretime_start_time" name="coretime_start_time" value="{{ old('coretime_start_time') }}">
            @error('coretime_start_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="coretime_end_time">コアタイム終了時刻</label>
            <input type="time" id="coretime_end_time" name="coretime_end_time" value="{{ old('coretime_end_time') }}">
            @error('coretime_end_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="night_shift_start_time">夜勤開始時刻</label>
            <input type="time" id="night_shift_start_time" name="night_shift_start_time" value="{{ old('night_shift_start_time') }}">
            @error('night_shift_start_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="night_shift_end_time">夜勤終了時刻</label>
            <input type="time" id="night_shift_end_time" name="night_shift_end_time" value="{{ old('night_shift_end_time') }}">
            @error('night_shift_end_time')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="break_minute">休憩時間（分）</label>
            <input type="number" id="break_minute" name="break_minute" value="{{ old('break_minute', 60) }}" min="0" max="255">
            @error('break_minute')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="holiday_type">休日タイプ <span style="color:red;">*</span></label>
            <select id="holiday_type" name="holiday_type" required>
                <option value="0" {{ old('holiday_type', '0') == '0' ? 'selected' : '' }}>週休制</option>
                <option value="1" {{ old('holiday_type') == '1' ? 'selected' : '' }}>月休制</option>
            </select>
            @error('holiday_type')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>法定休日 <span style="color:red;">*</span></label>
            <div>
                <label><input type="checkbox" name="legal_holiday[]" value="0" {{ is_array(old('legal_holiday')) && in_array('0', old('legal_holiday')) ? 'checked' : '' }}> 日曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="1" {{ is_array(old('legal_holiday')) && in_array('1', old('legal_holiday')) ? 'checked' : '' }}> 月曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="2" {{ is_array(old('legal_holiday')) && in_array('2', old('legal_holiday')) ? 'checked' : '' }}> 火曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="3" {{ is_array(old('legal_holiday')) && in_array('3', old('legal_holiday')) ? 'checked' : '' }}> 水曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="4" {{ is_array(old('legal_holiday')) && in_array('4', old('legal_holiday')) ? 'checked' : '' }}> 木曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="5" {{ is_array(old('legal_holiday')) && in_array('5', old('legal_holiday')) ? 'checked' : '' }}> 金曜日</label>
                <label><input type="checkbox" name="legal_holiday[]" value="6" {{ is_array(old('legal_holiday')) && in_array('6', old('legal_holiday')) ? 'checked' : '' }}> 土曜日</label>
            </div>
            @error('legal_holiday')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>法定外休日</label>
            <div>
                <label><input type="checkbox" name="non_legal_holiday[]" value="0" {{ is_array(old('non_legal_holiday')) && in_array('0', old('non_legal_holiday')) ? 'checked' : '' }}> 日曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="1" {{ is_array(old('non_legal_holiday')) && in_array('1', old('non_legal_holiday')) ? 'checked' : '' }}> 月曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="2" {{ is_array(old('non_legal_holiday')) && in_array('2', old('non_legal_holiday')) ? 'checked' : '' }}> 火曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="3" {{ is_array(old('non_legal_holiday')) && in_array('3', old('non_legal_holiday')) ? 'checked' : '' }}> 水曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="4" {{ is_array(old('non_legal_holiday')) && in_array('4', old('non_legal_holiday')) ? 'checked' : '' }}> 木曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="5" {{ is_array(old('non_legal_holiday')) && in_array('5', old('non_legal_holiday')) ? 'checked' : '' }}> 金曜日</label>
                <label><input type="checkbox" name="non_legal_holiday[]" value="6" {{ is_array(old('non_legal_holiday')) && in_array('6', old('non_legal_holiday')) ? 'checked' : '' }}> 土曜日</label>
            </div>
            @error('non_legal_holiday')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="work_deadline_date">勤務締め日 <span style="color:red;">*</span></label>
            <input type="number" id="work_deadline_date" name="work_deadline_date" value="{{ old('work_deadline_date', 31) }}" min="1" max="31" required>
            @error('work_deadline_date')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="initial_calculation_day_of_week">初期計算曜日 <span style="color:red;">*</span></label>
            <select id="initial_calculation_day_of_week" name="initial_calculation_day_of_week" required>
                <option value="0" {{ old('initial_calculation_day_of_week', '0') == '0' ? 'selected' : '' }}>日曜日</option>
                <option value="1" {{ old('initial_calculation_day_of_week') == '1' ? 'selected' : '' }}>月曜日</option>
                <option value="2" {{ old('initial_calculation_day_of_week') == '2' ? 'selected' : '' }}>火曜日</option>
                <option value="3" {{ old('initial_calculation_day_of_week') == '3' ? 'selected' : '' }}>水曜日</option>
                <option value="4" {{ old('initial_calculation_day_of_week') == '4' ? 'selected' : '' }}>木曜日</option>
                <option value="5" {{ old('initial_calculation_day_of_week') == '5' ? 'selected' : '' }}>金曜日</option>
                <option value="6" {{ old('initial_calculation_day_of_week') == '6' ? 'selected' : '' }}>土曜日</option>
            </select>
            @error('initial_calculation_day_of_week')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="initial_calculation_month">初期計算月 <span style="color:red;">*</span></label>
            <input type="number" id="initial_calculation_month" name="initial_calculation_month" value="{{ old('initial_calculation_month', 1) }}" min="1" max="12" required>
            @error('initial_calculation_month')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="initial_calculation_day">初期計算日 <span style="color:red;">*</span></label>
            <input type="number" id="initial_calculation_day" name="initial_calculation_day" value="{{ old('initial_calculation_day', 1) }}" min="1" max="31" required>
            @error('initial_calculation_day')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="overtime_calculation_day">残業計算日 <span style="color:red;">*</span></label>
            <input type="number" id="overtime_calculation_day" name="overtime_calculation_day" value="{{ old('overtime_calculation_day', 1) }}" min="1" max="31" required>
            @error('overtime_calculation_day')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="overtime_calculation_month">残業計算月 <span style="color:red;">*</span></label>
            <input type="number" id="overtime_calculation_month" name="overtime_calculation_month" value="{{ old('overtime_calculation_month', 1) }}" min="1" max="12" required>
            @error('overtime_calculation_month')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="counted_unfilled_overtime">未充当残業カウント <span style="color:red;">*</span></label>
            <select id="counted_unfilled_overtime" name="counted_unfilled_overtime" required>
                <option value="0" {{ old('counted_unfilled_overtime', '0') == '0' ? 'selected' : '' }}>カウントしない</option>
                <option value="1" {{ old('counted_unfilled_overtime') == '1' ? 'selected' : '' }}>カウントする</option>
            </select>
            @error('counted_unfilled_overtime')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="flex_type">フレックスタイプ <span style="color:red;">*</span></label>
            <select id="flex_type" name="flex_type" required>
                <option value="0" {{ old('flex_type', '0') == '0' ? 'selected' : '' }}>通常勤務</option>
                <option value="1" {{ old('flex_type') == '1' ? 'selected' : '' }}>フレックス</option>
            </select>
            @error('flex_type')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <button type="submit">登録</button>
            <a href="{{ route('employment_status.index') }}">キャンセル</a>
        </div>
    </form>
</x-app-layout>
