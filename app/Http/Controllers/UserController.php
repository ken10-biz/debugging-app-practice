<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        //dd($request->all());→リクエストデータは正しく送信されていたのでコメントアウト

        //\Log::info('User registration attempt', $request->all());

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        //\Log::info('User created successfully', ['user_id' => $user->id]);
        //-\Log:info()で処理の流れを追跡。今回はUser::create()（DB保存処理）の前と後にログを仕込んで確認
        //ミドルウェアでログを出力するようになったので、コントローラーのログは削除
        return redirect('/users');
    }
}
