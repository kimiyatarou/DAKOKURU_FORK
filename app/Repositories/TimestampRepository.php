<?php

namespace App\Repositories;

use App\Models\Timestamp;
use App\Models\User;
use App\Models\WorkPlace;
use DateTime;

class TimestampRepository
{
    /**
     * 指定された条件で打刻データを取得し、ユーザーごと・日付ごとに整理して返す
     *
     * @param object $request
     * @param string $period 'Y-m' format
     * @return array
     */
    public function getDailyTimestamps(object $request, string $period): array
    {
        $targetMonth = new DateTime($period);
        $firstDayOfMonth = $targetMonth->copy()->firstOfMonth()->format('Y-m-d');
        $lastDayOfMonth = $targetMonth->copy()->lastOfMonth()->format('Y-m-d');

        $query = User::query();

        // ユーザー名での絞り込み
        if ($request->filled('name_keywords')) {
            $words = explode(' ', str_replace('　', ' ', $request->name_keywords));
            $query->whereHas('name', function ($q) use ($words) {
                foreach ($words as $word) {
                    $q->where(function ($subq) use ($word) {
                        $subq->where('fn_jp', 'like', '%' . $word . '%')
                             ->orWhere('ln_jp', 'like', '%' . $word . '%');
                    });
                }
            });
        }

        // 部署での絞り込み
        if ($request->filled('department_id') && $request->department_id !== '0') {
            $query->whereHas('departmentAffiliation', function ($q) use ($request) {
                $q->where('department_id', (int)$request->department_id);
            });
        }

        // グループでの絞り込み
        if ($request->filled('group_id') && $request->group_id !== '0') {
            $query->whereHas('groupAffiliation', function ($q) use ($request) {
                $q->where('group_id', (int)$request->group_id);
            });
        }

        // 関連データをEager LoadingしてN+1問題を解決
        $users = $query->with([
            'name:user_id,fn_jp,ln_jp',
            'departmentAffiliation.department:id,name_jp',
            'employmentStatus',
            'timestamps' => function ($q) use ($firstDayOfMonth, $lastDayOfMonth) {
                $q->whereBetween('date', [$firstDayOfMonth, $lastDayOfMonth])
                  ->with('workPlace:id,name'); // workPlaceもEager Load
            }
        ])->get();

        return $this->formatTimestamps($users, $targetMonth);
    }

    /**
     * ユーザーコレクションを日別打刻データの配列にフォーマットする
     *
     * @param \Illuminate\Database\Eloquent\Collection $users
     * @param DateTime $targetMonth
     * @return array
     */
    private function formatTimestamps($users, DateTime $targetMonth): array
    {
        $dailyTimestampByUsers = [];
        $daysInMonth = (int)$targetMonth->format('t');
        $targetDays = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $targetDays[] = $targetMonth->format('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
        }

        foreach ($users as $user) {
            $userId = $user->id;
            $dailyTimestampByUsers[$userId] = [
                'name' => $user->name,
                'department_name' => $user->departmentAffiliation->department->name_jp ?? '未所属',
                'employment_status' => $user->employmentStatus,
                'daily_timestamp' => [],
            ];

            // 月の日付分ループし、空の配列で初期化
            foreach ($targetDays as $date) {
                $dailyTimestampByUsers[$userId]['daily_timestamp'][$date] = [];
            }

            // 存在する打刻データを日付をキーにして格納
            foreach ($user->timestamps as $timestamp) {
                $dailyTimestampByUsers[$userId]['daily_timestamp'][$timestamp->date][$timestamp->type] = [
                    'id' => $timestamp->id,
                    'time' => $timestamp->time,
                    'approved' => $timestamp->approved,
                    'work_place_id' => $timestamp->work_place_id,
                    // Eager Loadしたのでfindは不要
                    'work_place_name' => $timestamp->workPlace ? $timestamp->workPlace->name : '削除済みの勤務場所',
                ];
            }
        }

        return $dailyTimestampByUsers;
    }
}
