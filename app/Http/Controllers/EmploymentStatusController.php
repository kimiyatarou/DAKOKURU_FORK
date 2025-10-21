<?php

namespace App\Http\Controllers;

use App\Models\EmploymentStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmploymentStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $validatedKeyword = $request->validate([
            'keyword' => 'sometimes|required|string',
        ]);

        $query = EmploymentStatus::with(['user', 'user.name'])->whereNull('deleted_at');

        if ($validatedKeyword) {
            $keyword = $validatedKeyword['keyword'];
            $query = $query->whereHas('user.name', function ($q) use ($keyword) {
                $q->where('fn_jp', 'like', '%' . $keyword . '%')
                  ->orWhere('ln_jp', 'like', '%' . $keyword . '%')
                  ->orWhere('fn_en', 'like', '%' . $keyword . '%')
                  ->orWhere('ln_en', 'like', '%' . $keyword . '%');
            });
            $totalCount = $query->count();
        } else {
            $totalCount = null;
        }

        $employmentStatuses = $query->orderBy('contract_start_date', 'desc')->paginate(10);

        return view('employment_statuses.index', compact('employmentStatuses', 'totalCount'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::with('name')->whereNull('deleted_at')->get();
        return view('employment_statuses.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'business_start_time' => 'required|date_format:H:i',
            'business_end_time' => 'required|date_format:H:i',
            'coretime_start_time' => 'nullable|date_format:H:i',
            'coretime_end_time' => 'nullable|date_format:H:i',
            'night_shift_start_time' => 'nullable|date_format:H:i',
            'night_shift_end_time' => 'nullable|date_format:H:i',
            'break_minute' => 'nullable|integer|min:0|max:255',
            'holiday_type' => 'required|integer|min:0|max:255',
            'legal_holiday' => 'nullable|array',
            'non_legal_holiday' => 'nullable|array',
            'work_deadline_date' => 'required|integer|min:1|max:31',
            'initial_calculation_day_of_week' => 'required|integer|min:0|max:6',
            'initial_calculation_month' => 'required|integer|min:1|max:12',
            'initial_calculation_day' => 'required|integer|min:1|max:31',
            'overtime_calculation_day' => 'required|integer|min:1|max:31',
            'overtime_calculation_month' => 'required|integer|min:1|max:12',
            'counted_unfilled_overtime' => 'required|integer|min:0|max:255',
            'flex_type' => 'required|integer|min:0|max:255',
        ]);

        // Ensure arrays are not null
        $validatedData['legal_holiday'] = $validatedData['legal_holiday'] ?? [];
        $validatedData['non_legal_holiday'] = $validatedData['non_legal_holiday'] ?? [];

        // Check for duplicate
        $exists = EmploymentStatus::where('user_id', $validatedData['user_id'])
            ->where('contract_start_date', $validatedData['contract_start_date'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['contract_start_date' => 'この従業員の契約開始日はすでに登録されています。']);
        }

        $employmentStatus = new EmploymentStatus;
        $employmentStatus->user_id = $validatedData['user_id'];
        $employmentStatus->contract_start_date = $validatedData['contract_start_date'];
        $employmentStatus->contract_end_date = $validatedData['contract_end_date'];
        $employmentStatus->business_start_time = $validatedData['business_start_time'];
        $employmentStatus->business_end_time = $validatedData['business_end_time'];
        $employmentStatus->coretime_start_time = $validatedData['coretime_start_time'];
        $employmentStatus->coretime_end_time = $validatedData['coretime_end_time'];
        $employmentStatus->night_shift_start_time = $validatedData['night_shift_start_time'];
        $employmentStatus->night_shift_end_time = $validatedData['night_shift_end_time'];
        $employmentStatus->break_minute = $validatedData['break_minute'];
        $employmentStatus->holiday_type = $validatedData['holiday_type'];
        $employmentStatus->legal_holiday = json_encode($validatedData['legal_holiday']);
        $employmentStatus->non_legal_holiday = json_encode($validatedData['non_legal_holiday']);
        $employmentStatus->work_deadline_date = $validatedData['work_deadline_date'];
        $employmentStatus->initial_calculation_day_of_week = $validatedData['initial_calculation_day_of_week'];
        $employmentStatus->initial_calculation_month = $validatedData['initial_calculation_month'];
        $employmentStatus->initial_calculation_day = $validatedData['initial_calculation_day'];
        $employmentStatus->overtime_calculation_day = $validatedData['overtime_calculation_day'];
        $employmentStatus->overtime_calculation_month = $validatedData['overtime_calculation_month'];
        $employmentStatus->counted_unfilled_overtime = $validatedData['counted_unfilled_overtime'];
        $employmentStatus->flex_type = $validatedData['flex_type'];
        $employmentStatus->save();

        return redirect()->route('employment_status.index')->with('success', '雇用状態の登録に成功しました。');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmploymentStatus  $employmentStatus
     * @return \Illuminate\Http\Response
     */
    public function show(EmploymentStatus $employmentStatus)
    {
        $employmentStatus->load(['user', 'user.name']);
        return view('employment_statuses.show', compact('employmentStatus'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EmploymentStatus  $employmentStatus
     * @return \Illuminate\Http\Response
     */
    public function edit(EmploymentStatus $employmentStatus)
    {
        $users = User::with('name')->whereNull('deleted_at')->get();
        $employmentStatus->load(['user', 'user.name']);
        return view('employment_statuses.edit', compact('employmentStatus', 'users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EmploymentStatus  $employmentStatus
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, EmploymentStatus $employmentStatus)
    {
        $validatedData = $request->validate([
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'business_start_time' => 'required|date_format:H:i',
            'business_end_time' => 'required|date_format:H:i',
            'coretime_start_time' => 'nullable|date_format:H:i',
            'coretime_end_time' => 'nullable|date_format:H:i',
            'night_shift_start_time' => 'nullable|date_format:H:i',
            'night_shift_end_time' => 'nullable|date_format:H:i',
            'break_minute' => 'nullable|integer|min:0|max:255',
            'holiday_type' => 'required|integer|min:0|max:255',
            'legal_holiday' => 'nullable|array',
            'non_legal_holiday' => 'nullable|array',
            'work_deadline_date' => 'required|integer|min:1|max:31',
            'initial_calculation_day_of_week' => 'required|integer|min:0|max:6',
            'initial_calculation_month' => 'required|integer|min:1|max:12',
            'initial_calculation_day' => 'required|integer|min:1|max:31',
            'overtime_calculation_day' => 'required|integer|min:1|max:31',
            'overtime_calculation_month' => 'required|integer|min:1|max:12',
            'counted_unfilled_overtime' => 'required|integer|min:0|max:255',
            'flex_type' => 'required|integer|min:0|max:255',
        ]);

        // Ensure arrays are not null
        $validatedData['legal_holiday'] = $validatedData['legal_holiday'] ?? [];
        $validatedData['non_legal_holiday'] = $validatedData['non_legal_holiday'] ?? [];

        $employmentStatus->contract_end_date = $validatedData['contract_end_date'];
        $employmentStatus->business_start_time = $validatedData['business_start_time'];
        $employmentStatus->business_end_time = $validatedData['business_end_time'];
        $employmentStatus->coretime_start_time = $validatedData['coretime_start_time'];
        $employmentStatus->coretime_end_time = $validatedData['coretime_end_time'];
        $employmentStatus->night_shift_start_time = $validatedData['night_shift_start_time'];
        $employmentStatus->night_shift_end_time = $validatedData['night_shift_end_time'];
        $employmentStatus->break_minute = $validatedData['break_minute'];
        $employmentStatus->holiday_type = $validatedData['holiday_type'];
        $employmentStatus->legal_holiday = json_encode($validatedData['legal_holiday']);
        $employmentStatus->non_legal_holiday = json_encode($validatedData['non_legal_holiday']);
        $employmentStatus->work_deadline_date = $validatedData['work_deadline_date'];
        $employmentStatus->initial_calculation_day_of_week = $validatedData['initial_calculation_day_of_week'];
        $employmentStatus->initial_calculation_month = $validatedData['initial_calculation_month'];
        $employmentStatus->initial_calculation_day = $validatedData['initial_calculation_day'];
        $employmentStatus->overtime_calculation_day = $validatedData['overtime_calculation_day'];
        $employmentStatus->overtime_calculation_month = $validatedData['overtime_calculation_month'];
        $employmentStatus->counted_unfilled_overtime = $validatedData['counted_unfilled_overtime'];
        $employmentStatus->flex_type = $validatedData['flex_type'];
        $employmentStatus->save();

        return redirect()->route('employment_status.index')->with('success', '雇用状態の更新に成功しました。');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmploymentStatus  $employmentStatus
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmploymentStatus $employmentStatus)
    {
        $employmentStatus->delete();
        return redirect()->route('employment_status.index')->with('success', '雇用状態の削除に成功しました。');
    }
}
