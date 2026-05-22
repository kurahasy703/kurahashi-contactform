@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('header')

<div class="header-nav">

    <a class="header-nav__button" href="/register">
        register
    </a>

</div>

@endsection

@section('content')

<div class="login">

    <div class="login__heading">
        <h2>Login</h2>
    </div>

    <form class="form" action="/login" method="post">

        @csrf

        <div class="login-form">

            <!-- email -->

            <div class="form__group">

                <label class="form__label">
                    メールアドレス
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="例: test@example.com">

            </div>

            <!-- password -->

            <div class="form__group">

                <label class="form__label">
                    パスワード
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="例: coachtech1106">

            </div>

            <!-- button -->

            <div class="form__button">

                <button
                    class="form__button-submit"
                    type="submit">
                    ログイン
                </button>

            </div>

        </div>

    </form>

</div>

@endsection