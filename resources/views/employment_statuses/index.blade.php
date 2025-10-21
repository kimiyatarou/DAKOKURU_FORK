<x-app-layout>
    <h2>雇用状態一覧</h2>
    <div>
        <!-- 検索フォーム -->
        <div>
            <form method="get" action="{{route('employment_status.index')}}">
                <div>
                    <label for="keyword">キーワード</label>
                    <input id="keyword" type="text" name="keyword" placeholder="従業員名を検索" value="{{ old('keyword') }}">
                    <input type="submit" value="検索">
                @if(request('keyword'))
                    <a href="{{ route('employment_status.index') }}" class="btn btn-secondary">クリア</a>
                @endif
                </div>
                <span>{{$errors->first('keyword')}}</span>
            </form>
        </div>

        <!-- 画面遷移ボタン -->
        <a href="{{ route('employment_status.create') }}">雇用状態新規追加</a>

        <!-- 登録が成功した場合表示 -->
        @if(session('success'))
            <div>
                {{ session('success') }}
            </div>
        @endif

        <!-- 検索結果のヒット数表示 (検索が行われた場合のみ) -->
        @if($totalCount !== null)
            <p>検索結果: {{ $totalCount }} 件</p>
        @endif

        <!-- 雇用状態一覧 -->
        <div>
            <table>
                <thead>
                    <tr>
                        <th>従業員名</th>
                        <th>契約開始日</th>
                        <th>契約終了日</th>
                        <th>勤務開始時刻</th>
                        <th>勤務終了時刻</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($employmentStatuses as $status)
                    <tr>
                        <td>
                            @if($status->user && $status->user->name)
                                {{ $status->user->name->ln_jp }} {{ $status->user->name->fn_jp }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $status->contract_start_date->format('Y年m月d日') }}</td>
                        <td>{{ $status->contract_end_date ? $status->contract_end_date->format('Y年m月d日') : '無期限' }}</td>
                        <td>{{ $status->business_start_time }}</td>
                        <td>{{ $status->business_end_time }}</td>
                        <td>
                            <a href="{{ route('employment_status.show', $status->id) }}">詳細</a>
                            <a href="{{ route('employment_status.edit', $status->id) }}">編集</a>
                            <form method="POST" action="{{ route('employment_status.destroy', $status->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">雇用状態が登録されていません</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <!-- ページネーション(検索結果保持) -->
            {{ $employmentStatuses->appends(request()->all())->links() }}
        </div>

    </div>
</x-app-layout>
