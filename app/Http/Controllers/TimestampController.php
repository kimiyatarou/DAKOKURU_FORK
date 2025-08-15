<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetTimestampsRequest;
use App\Http\Requests\StoreTimestampRequest;
use App\Models\Timestamp;
use App\Models\WorkPlace;
use App\Models\Department;
use App\Models\Group;
use App\Repositories\TimestampRepository;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Datetime;

class TimestampController extends Controller
{
    private $timestampRepository;
    private $attendanceService;

    public function __construct(TimestampRepository $timestampRepository, AttendanceService $attendanceService)
    {
        $this->timestampRepository = $timestampRepository;
        $this->attendanceService = $attendanceService;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $places = WorkPlace::query()->where('deleted_at', null)->get();
        $timestampHistories = $this->getTimestampHistories();

        return view('timestamps.create', compact('places', 'timestampHistories'));
    }

    /**
     * @param int $userId
     * @return array
     */
    private function getTimestampHistories(int $userId = null)
    {
        $timestamps = Timestamp::query()
            ->where('user_id', $userId ? : Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(config('attendance.history_display_limit', 12))
            ->get();

        $timestampHistories = [];
        $limitTime = new DateTime(config('attendance.day_change_time', '05:00'));

        foreach ($timestamps as $stamp) {
            $stampTime = new DateTime($stamp->time);
            if ($stampTime < $limitTime) {
                $stampHour = $stampTime->format('H') + 24;
                $stampMinute = $stampTime->format('i');
                $formatedTime = $stampHour . ':' . $stampMinute;
            } else {
                $formatedTime = $stampTime->format('H:i');
            }

            $timestampHistories[] = [
                'date' => $stamp->date,
                'time' => $formatedTime,
                'type' => $stamp->type
            ];
        }

        return $timestampHistories;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTimestampRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTimestampRequest $request)
    {
        $validated = $request->validated();

        $currentDateTime = new DateTime();
        $currentTime = new DateTime($currentDateTime->format('H:i'));

        $limitTime = new DateTime(config('attendance.day_change_time', '05:00'));
        if ($currentTime < $limitTime) {
            $currentDateTime->modify('-1 day');
        }
        $fixedDate = new DateTime($currentDateTime->format('Y-m-d'));

        $timestamp = new Timestamp();
        $timestamp->user_id = Auth::id();
        $timestamp->date = $fixedDate->format('Y-m-d');
        $timestamp->time = $currentTime->format('H:i:s');
        $timestamp->type = $validated['type'];
        $timestamp->work_place_id = $validated['work_place'];
        $timestamp->remark = null;
        $timestamp->approved = config('attendance.default_approval_status', 0);

        $timestamp->save();

        return redirect()->route('timestamp.create')->with('success', '打刻が登録されました。');
    }

    /**
     * @param GetTimestampsRequest $request
     * @return \Illuminate\Http\Response
     */
    public function getDailyTimestampByUsers(GetTimestampsRequest $request)
    {
        $validated = $request->validated();
        $period = $validated['period'];

        // period以外の検索条件があるかどうかのフラグ
        $hasSearchConditions = $request->filled('name_keywords') || $request->filled('department_id') || $request->filled('group_id');

        // 初回アクセス時（検索ボタン押下前）はデータを取得しない
        if (!$request->has('user_search') && !$request->has('month_search') && !$request->has('to_last_month') && !$request->has('to_next_month')) {
            $dailyTimestampByUsers = [];
        } else {
            $dailyTimestampByUsers = $this->timestampRepository->getDailyTimestamps($request, $period);
        }

        $targetMonth = new DateTime($period);
        if ($request->has('to_last_month')) {
            $targetMonth->modify('-1 month');
        } elseif ($request->has('to_next_month')) {
            $targetMonth->modify('+1 month');
        }
        $period = $targetMonth->format('Y-m');

        $daysInMonth = (int)$targetMonth->format('t');
        $targetDays = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $targetDays[] = $targetMonth->format('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
        }

        return view('timestamps.users_daily_timestamps', [
            'dailyTimestampByUsers' => $dailyTimestampByUsers,
            'targetDays' => $targetDays,
            'departments' => Department::get(),
            'groups' => Group::get(),
            'period' => $period,
            'oldNameKeywords' => $request->name_keywords,
            'oldDepartmentId' => $request->department_id,
            'oldGroupId' => $request->group_id,
            'currentPage' => 'users_daily_timestamps'
        ]);
    }

    /**
     * @param GetTimestampsRequest $request
     * @return \Illuminate\Http\Response
     */
    public function getDailyAttendanceTotallingByUsers(GetTimestampsRequest $request)
    {
        $validated = $request->validated();
        $period = $validated['period'];

        // 初回アクセス時はデータを取得・計算しない
        if (!$request->has('user_search') && !$request->has('month_search') && !$request->has('to_last_month') && !$request->has('to_next_month')) {
            $usersAttendanceTotal = [];
        } else {
            $dailyTimestamps = $this->timestampRepository->getDailyTimestamps($request, $period);
            $usersAttendanceTotal = $this->attendanceService->calculateAttendanceTotals($dailyTimestamps);
        }

        $targetMonth = new DateTime($period);
        if ($request->has('to_last_month')) {
            $targetMonth->modify('-1 month');
        } elseif ($request->has('to_next_month')) {
            $targetMonth->modify('+1 month');
        }
        $period = $targetMonth->format('Y-m');

        return view('timestamps.users_daily_attendance_totalling', [
            'usersAttendanceTotal' => $usersAttendanceTotal,
            'departments' => Department::get(),
            'groups' => Group::get(),
            'period' => $period,
            'oldNameKeywords' => $request->name_keywords,
            'oldDepartmentId' => $request->department_id,
            'oldGroupId' => $request->group_id,
            'currentPage' => 'users_daily_attendance_totalling'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Timestamp  $timestamp
     * @return \Illuminate\Http\Response
     */
    public function edit(Timestamp $timestamp)
    {
        // TODO: 打刻修正機能は未実装
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Timestamp  $timestamp
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Timestamp $timestamp)
    {
        // TODO: 打刻修正機能は未実装
    }
}
