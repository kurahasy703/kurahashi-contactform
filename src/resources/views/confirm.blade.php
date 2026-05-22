<!-- resources/views/confirm.blade.php -->

@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')

<div class="confirm">

    <h2 class="confirm__heading">
        Confirm
    </h2>

    <form action="/thanks" method="post">
        @csrf

        <table class="confirm-table">

            <tr>
                <th>お名前</th>
                <td>{{ $contact['last_name'] }}　{{ $contact['first_name'] }}

                    <input type="hidden" name="last_name"
                        value="{{ $contact['last_name'] }}">

                    <input type="hidden" name="first_name"
                        value="{{ $contact['first_name'] }}">
                </td>
            </tr>

            <tr>
                <th>性別</th>
                <td>

                    @php
                    $genderText = [
                    '1' => '男性',
                    '2' => '女性',
                    '3' => 'その他'
                    ];
                    @endphp

                    {{ $genderText[$contact['gender']] }}

                    <input type="hidden" name="gender"
                        value="{{ $contact['gender'] }}">
                </td>
            </tr>

            <tr>
                <th>メールアドレス</th>
                <td>
                    {{ $contact['email'] }}

                    <input type="hidden" name="email"
                        value="{{ $contact['email'] }}">
                </td>
            </tr>

            <tr>
                <th>電話番号</th>
                <td>
                    {{ $contact['tel1'] }}
                    {{ $contact['tel2'] }}
                    {{ $contact['tel3'] }}

                    <input type="hidden" name="tel1"
                        value="{{ $contact['tel1'] }}">

                    <input type="hidden" name="tel2"
                        value="{{ $contact['tel2'] }}">

                    <input type="hidden" name="tel3"
                        value="{{ $contact['tel3'] }}">
                </td>
            </tr>

            <tr>
                <th>住所</th>
                <td>
                    {{ $contact['address'] }}

                    <input type="hidden" name="address"
                        value="{{ $contact['address'] }}">
                </td>
            </tr>

            <tr>
                <th>建物名</th>
                <td>
                    {{ $contact['building'] }}

                    <input type="hidden" name="building"
                        value="{{ $contact['building'] }}">
                </td>
            </tr>

            <tr>
                <th>お問い合わせの種類</th>
                <td>
                    {{ $contact['category_content'] }}

                    <input type="hidden" name="category_id"
                        value="{{ $contact['category_id'] }}">
                </td>
            </tr>

            <tr>
                <th>お問い合わせ内容</th>
                <td class="confirm-table__detail">
                    {{ $contact['detail'] }}

                    <input type="hidden" name="detail"
                        value="{{ $contact['detail'] }}">
                </td>
            </tr>

        </table>

        <div class="form__button">

            <button class="form__button-submit" type="submit">
                送信
            </button>

            <a class="form__button-back"
                href="#"
                onclick="history.back(); return false;">
                修正
            </a>

        </div>

    </form>

</div>

@endsection