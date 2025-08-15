<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Timestamp;
use App\Policies\ApprovalPolicy;
use App\Repositories\TimestampRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DateTime;

class ApprovalController extends Controller
{
    private $timestampRepository;

    public function __construct(TimestampRepository $timestampRepository)
    {
        $this->timestampRepository = $timestampRepository;
        $this->middleware('can:viewAny,App\Models\User')->only('index');
        $this->middleware('can:view,user')->only('show');
        $this->middleware('can:update,user')->only('update');
    }

    /**
     * Display a listing of users with timestamps pending approval.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $approver = Auth::user();
        $approver->load('groups.authorities');

        $targetGroupIds = collect();
        $isGlobalApprover = false;

        foreach ($approver->groups as $group) {
            foreach ($group->authorities as $authority) {
                if (in_array(ApprovalPolicy::TIMESTAMP_APPROVAL_AUTHORITY, json_decode($authority->authorities, true))) {
                    if (is_null($authority->target_group_id)) {
                        $isGlobalApprover = true;
                        break 2; // Exit both loops
                    }
                    $targetGroupIds->push($authority->target_group_id);
                }
            }
        }

        if ($isGlobalApprover) {
            $managedUsers = User::with('name')
                ->where('id', '!=', $approver->id) // Exclude self
                ->withCount(['timestamps' => fn ($query) => $query->where('approved', false)])
                ->get();
        } else {
            $managedUsers = User::with('name')
                ->where('id', '!=', $approver->id) // Exclude self
                ->whereHas('groups', fn ($query) => $query->whereIn('group_id', $targetGroupIds->unique()->all()))
                ->withCount(['timestamps' => fn ($query) => $query->where('approved', false)])
                ->get();
        }

        return view('approvals.index', compact('managedUsers'));
    }

    /**
     * Display the specified user's timestamps for approval.
     *
     * @param  \App\Models\User  $user
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function show(User $user, Request $request)
    {
        $period = $request->input('period', (new DateTime())->format('Y-m'));
        $targetMonth = new DateTime($period);

        if ($request->has('to_last_month')) {
            $targetMonth->modify('-1 month');
        } elseif ($request->has('to_next_month')) {
            $targetMonth->modify('+1 month');
        }
        $period = $targetMonth->format('Y-m');

        // Create a mock request object for the repository
        $mockRequest = new \Illuminate\Http\Request();
        $mockRequest->merge([
            'name_keywords' => $user->name->ln_jp . ' ' . $user->name->fn_jp,
        ]);

        $dailyTimestampData = $this->timestampRepository->getDailyTimestamps($mockRequest, $period);
        $dailyTimestampByUser = $dailyTimestampData[$user->id] ?? null;

        $daysInMonth = (int)$targetMonth->format('t');
        $targetDays = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $targetDays[] = $targetMonth->format('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
        }

        return view('approvals.show', compact('user', 'dailyTimestampByUser', 'period', 'targetDays'));
    }

    /**
     * Update the approval status of the specified timestamps.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'approved_timestamps' => 'nullable|array',
            'approved_timestamps.*' => 'integer|exists:timestamps,id',
        ]);

        if (!empty($validated['approved_timestamps'])) {
            Timestamp::where('user_id', $user->id)
                ->whereIn('id', $validated['approved_timestamps'])
                ->update(['approved' => true]);
        }

        return redirect()->route('approvals.show', ['user' => $user, 'period' => $request->input('period')])
                         ->with('success', '打刻の承認状況を更新しました。');
    }
}
