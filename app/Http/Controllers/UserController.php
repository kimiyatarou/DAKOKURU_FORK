<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Name;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('users.index', [
            'users' => User::with('name')->get()
        ]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $validatedData = $request->validated();

        $user = new User;
        $user->email = $validatedData['email'];
        $user->password = bcrypt($validatedData['password']);
        $user->employee_no = $validatedData['employee_no'];
        $user->joining_date = $validatedData['joining_date'];
        $user->save();

        $name = new Name;
        $name->fn_jp = $validatedData['fn_jp'];
        $name->fn_jp_hira = $validatedData['fn_jp_hira'];
        $name->fn_jp_kata = $validatedData['fn_jp_kata'];
        $name->fn_en = $validatedData['fn_en'];
        $name->ln_jp = $validatedData['ln_jp'];
        $name->ln_jp_hira = $validatedData['ln_jp_hira'];
        $name->ln_jp_kata = $validatedData['ln_jp_kata'];
        $name->ln_en = $validatedData['ln_en'];
        $name->oln_jp = $validatedData['oln_jp'] ?? null;
        $name->oln_jp_hira = $validatedData['oln_jp_hira'] ?? null;
        $name->oln_jp_kata = $validatedData['oln_jp_kata'] ?? null;
        $name->oln_en = $validatedData['oln_en'] ?? null;
        $name->mn_jp = $validatedData['mn_jp'] ?? null;
        $name->mn_jp_hira = $validatedData['mn_jp_hira'] ?? null;
        $name->mn_jp_kata = $validatedData['mn_jp_kata'] ?? null;
        $name->mn_en = $validatedData['mn_en'] ?? null;
        $name->english_notation = $validatedData['display_first_name'] ?? false;
        $name->user_id = $user->id;
        $name->save();

        return redirect()->route('user.index')->with('success', 'ユーザーの登録に成功しました。');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::with('name')->findOrFail($id);
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::with('name')->findOrFail($id);
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  UpdateUserRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $validatedData = $request->validated();
        $user = User::findOrFail($id);

        // Update user basic info
        $user->email = $validatedData['email'];
        if (!empty($validatedData['password'])) {
            $user->password = bcrypt($validatedData['password']);
        }
        $user->employee_no = $validatedData['employee_no'];
        $user->joining_date = $validatedData['joining_date'];
        $user->retirement_date = $validatedData['retirement_date'] ?? null;
        $user->save();

        // Update user name info
        $name = $user->name;
        if (!$name) {
            $name = new Name;
            $name->user_id = $user->id;
        }

        $name->fn_jp = $validatedData['fn_jp'];
        $name->fn_jp_hira = $validatedData['fn_jp_hira'];
        $name->fn_jp_kata = $validatedData['fn_jp_kata'];
        $name->fn_en = $validatedData['fn_en'];
        $name->ln_jp = $validatedData['ln_jp'];
        $name->ln_jp_hira = $validatedData['ln_jp_hira'];
        $name->ln_jp_kata = $validatedData['ln_jp_kata'];
        $name->ln_en = $validatedData['ln_en'];
        $name->oln_jp = $validatedData['oln_jp'] ?? null;
        $name->oln_jp_hira = $validatedData['oln_jp_hira'] ?? null;
        $name->oln_jp_kata = $validatedData['oln_jp_kata'] ?? null;
        $name->oln_en = $validatedData['oln_en'] ?? null;
        $name->mn_jp = $validatedData['mn_jp'] ?? null;
        $name->mn_jp_hira = $validatedData['mn_jp_hira'] ?? null;
        $name->mn_jp_kata = $validatedData['mn_jp_kata'] ?? null;
        $name->mn_en = $validatedData['mn_en'] ?? null;
        $name->english_notation = $validatedData['display_first_name'] ?? false;
        $name->save();

        return redirect()->route('user.index')->with('success', 'ユーザー情報を更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // ソフトデリート（Userモデルがソフトデリートをサポートしている場合）
        $user->delete();

        return redirect()->route('user.index')->with('success', 'ユーザーを削除しました。');
    }
}
