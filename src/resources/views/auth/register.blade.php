@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('header')

<div class="header-nav">

    <a class="header-nav__button" href="/login">
        login
    </a>

</div>

@endsection

@section('content')

<div class="register">

    <div class="register__heading">
        <h2>Register</h2>
    </div>

    <form
        class="form"
        action="/register"
        method="post">

        @csrf

        <div class="register-form">

            <!-- 名前 -->

            <div class="form__group">

                <label class="form__label">
                    お名前
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="例: 山田 太郎">

                @error('name')
                <div class="form__error">
                    {{ $message }}
                </div>
                @enderror

            </div>

            <!-- メール -->

            <div class="form__group">

                <label class="form__label">
                    メールアドレス
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="例: test@example.com">

                @error('email')
                <div class="form__error">
                    {{ $message }}
                </div>
                @enderror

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

                @error('password')
                <div class="form__error">
                    {{ $message }}
                </div>
                @enderror

            </div>

            <!-- button -->

            <div class="form__button">

                <button
                    class="form__button-submit"
                    type="submit">
                    登録
                </button>

            </div>

        </div>

    </form>

</div>

@endsection