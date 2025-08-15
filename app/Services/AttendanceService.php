<?php

namespace App\Services;

use App\Models\EmploymentStatus;
use DateTime;

class AttendanceService
{
    /**
     * 勤怠データの集計を行う
     *
     * @param array $dailyTimestampByUsers
     * @return array
     */
    public function calculateAttendanceTotals(array $dailyTimestampByUsers): array
    {
        $total = [];

        // TODO: 現在の前提
        //     ・勤怠締め日は月末
        //     ・出勤・退勤が0〜24時の間にそれぞれ1つずつだけ確実にある前提(FIXME: 日付を超えた処理を考慮していない)
        //     ・フレックス無し
        //     ・FIXME: 休日は誰しも週に2日間、つまりlegal_holidayとnon_legal_holidayそれぞれjson型だが、数字が"1つだけ"入っているとする
        foreach ($dailyTimestampByUsers as $userId => $dailyTimestampByUser) {
            // EmploymentStatusは事前にEager loadしておくことを想定
            $employmentStatus = $dailyTimestampByUser['employment_status'] ?? EmploymentStatus::query()->where('user_id', $userId)->first();

            if (!$employmentStatus) {
                // 雇用ステータスがないユーザーはスキップ
                continue;
            }

            if (!isset($total[$userId])) {
                $total[$userId] = [
                    '出勤日数' => 0,
                    '欠勤日数' => 0,
                    '遅刻日数' => 0,
                    '早退日数' => 0,
                    '所定休日出勤日数' => 0,
                    '法定休日出勤日数' => 0,
                    '総労働時間' => 0,
                    '所定労働時間' => 0,
                    '時間外労働時間' => 0,
                    '深夜労働時間' => 0,
                    '法定休日労働時間' => 0,
                    '法定休日深夜労働時間' => 0,
                    '遅刻時間' => 0,
                    '早退時間' => 0,
                    '休憩時間' => 0,
                ];
            }

            // NOTE: 可読性を優先し、再利用できるコードをあえてまとめていない
            foreach ($dailyTimestampByUser['daily_timestamp'] as $date => $timestampByTypeByDay) {

                $dayOfWeekday = (new DateTime($date))->format('w');
                $legalHolidayWorkFlg = 0;

                if ($timestampByTypeByDay === []) {
                    // 【欠勤】
                    // TODO: 休日設定がjsonではなくなる変更に追従する
                    if ($dayOfWeekday != ($employmentStatus->non_legal_holiday[1] ?? null) && $dayOfWeekday != ($employmentStatus->legal_holiday[1] ?? null)) {
                        ++$total[$userId]['欠勤日数'];
                    }
                    continue;
                }

                // 【所定休日出勤日数/法定休日出勤日数】
                // TODO: 休日設定がjsonではなくなる変更に追従する
                if (isset($employmentStatus->non_legal_holiday[1]) && $dayOfWeekday == $employmentStatus->non_legal_holiday[1]) {
                    ++$total[$userId]['所定休日出勤日数'];
                }

                // TODO: 休日設定がjsonではなくなる変更に追従する
                if (isset($employmentStatus->legal_holiday[1]) && $dayOfWeekday == $employmentStatus->legal_holiday[1]) {
                    ++$total[$userId]['法定休日出勤日数'];
                    $legalHolidayWorkFlg = 1;
                }

                if (!isset($timestampByTypeByDay[1]) || !isset($timestampByTypeByDay[4])) {
                    // TODO: 打刻修正が必要な日となるので仕様を固めて実装
                    continue;
                }

                // 【出勤日数】
                ++$total[$userId]['出勤日数'];

                // 【遅刻日数/遅刻時間】
                if ($timestampByTypeByDay[1]['time'] > $employmentStatus->business_start_time) {
                    ++$total[$userId]['遅刻日数'];
                    $total[$userId]['遅刻時間'] += round((strtotime($timestampByTypeByDay[1]['time']) - strtotime($employmentStatus->business_start_time)) / 3600, 3);
                }

                // 【早退日数/早退時間】
                if ($timestampByTypeByDay[4]['time'] < $employmentStatus->business_end_time) {
                    ++$total[$userId]['早退日数'];
                    $total[$userId]['早退時間'] += round((strtotime($employmentStatus->business_start_time) - strtotime($timestampByTypeByDay[4]['time'])) / 3600, 3);
                }

                // 【総労働時間/所定労働時間/時間外労働/深夜残業時間】
                $totalWorkTime = round((strtotime($timestampByTypeByDay[4]['time']) - strtotime($timestampByTypeByDay[1]['time'])) / 3600, 3);

                // NOTE: 「早出残業」にも対応している
                $earlyOvertime = round((strtotime($employmentStatus->business_start_time) - strtotime($timestampByTypeByDay[1]['time'])) / 3600, 3);
                $lateOvertime = round((strtotime($timestampByTypeByDay[4]['time']) - strtotime($employmentStatus->business_end_time)) / 3600, 3);
                $overtime = (($earlyOvertime > 0) ? $earlyOvertime : 0) + (($lateOvertime > 0) ? $lateOvertime : 0);

                // NOTE: 深夜3時などに開始した場合の「早出深夜残業」にも対応している
                $earlyNightOvertime = round((strtotime($employmentStatus->night_shift_end_time) - strtotime($timestampByTypeByDay[1]['time'])) / 3600, 3);
                $lateNightOvertime = round((strtotime($timestampByTypeByDay[4]['time']) - strtotime($employmentStatus->night_shift_start_time)) / 3600, 3);
                $nightOvertime = (($earlyNightOvertime > 0) ? $earlyNightOvertime : 0) + (($lateNightOvertime > 0) ? $lateNightOvertime : 0);

                $total[$userId]['総労働時間'] += $totalWorkTime;
                $total[$userId]['深夜労働時間'] += $nightOvertime;
                $total[$userId]['時間外労働時間'] += $overtime;
                $total[$userId]['所定労働時間'] += $totalWorkTime - $nightOvertime - $overtime;

                // 【法定休日労働時間/法定休日深夜労働時間】
                if ($legalHolidayWorkFlg === 1) {
                    $total[$userId]['法定休日労働時間'] += $totalWorkTime;
                    $total[$userId]['法定休日深夜労働時間'] += $nightOvertime;
                }

                // 【休憩時間】
                if (isset($timestampByTypeByDay[2]) && isset($timestampByTypeByDay[3])) {
                    $total[$userId]['休憩時間'] += round((strtotime($timestampByTypeByDay[3]['time']) - strtotime($timestampByTypeByDay[2]['time'])) / 3600, 3);
                }
            }
        }

        // dailyTimestampByUsersに集計結果をマージして返す
        foreach ($total as $userId => $userTotal) {
            $dailyTimestampByUsers[$userId]['total'] = $userTotal;
        }

        return $dailyTimestampByUsers;
    }
}
