@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('header-button')
<form action="/logout" method="post">
    @csrf
    <button class="header-nav__link">logout</button>
</form>
@endsection

@section('content')
<div class="admin-container">
    <h2 class="admin-title">Admin</h2>

    <div class="admin__search-box">
        <form class="admin__search-form" action="/search" method="get">
            <input type="text" name="keyword" class="search-input__keyword" placeholder="名前やメールアドレスを入力してください" value="{{ request('keyword') }}">
            <select name="gender">
                <option value="">性別</option>
                <option value="1">男性</option>
                <option value="2">女性</option>
                <option value="3">その他</option>
            </select>
            <select name="category_id">
                <option value="">お問い合わせの種類</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->content }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}">
            <button class="search-form__btn" type="submit">検索</button>
            <a href="/admin" class="search-form__reset">リセット</a>
        </form>
    </div>

    <div class="admin-actions">
        <a href="/export" class="export-btn">エクスポート</a>
        <div class="pagination">
            {{ $contacts->onEachSide(2)->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </div>

    <table class="admin-table">
        <thead class="admin-table__header">
            <tr>
                <th>お名前</th>
                <th>性別</th>
                <th>メールアドレス</th>
                <th>お問い合わせの種類</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
            <tr class="admin-table__row">
                <td class="admin-table__data">{{ $contact->last_name }} {{ $contact->first_name }}</td>
                <td class="admin-table__data">
                    @if($contact->gender == 1) 男性 @elseif($contact->gender == 2) 女性 @else その他 @endif
                </td>
                <td class="admin-table__data">{{ $contact->email }}</td>
                <td class="admin-table__data">{{ $contact->category->content }}</td>
                <td class="admin-table__data">
                    <a href="#modal-{{ $contact->id }}" class="detail-btn">詳細</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- モーダル (詳細表示・削除) --}}
    @foreach($contacts as $contact)
    <div class="modal" id="modal-{{ $contact->id }}">
        <a href="#!" class="modal-overlay"></a>
        <div class="modal-inner">
            <a href="#!" class="modal-close">×</a>
            <table class="modal-detail-table">
                <tr>
                    <th>お名前</th>
                    <td>{{ $contact->last_name }} {{ $contact->first_name }}</td>
                </tr>
                <tr>
                    <th>性別</th>
                    <td>{{ $contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他') }}</td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td>{{ $contact->email }}</td>
                </tr>
                <tr>
                    <th>電話番号</th>
                    <td>{{ $contact->tel }}</td>
                </tr>
                <tr>
                    <th>住所</th>
                    <td>{{ $contact->address }}</td>
                </tr>
                <tr>
                    <th>建物名</th>
                    <td>{{ $contact->building }}</td>
                </tr>
                <tr>
                    <th>お問い合わせの種類</th>
                    <td>{{ $contact->category->content }}</td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td>{{ $contact->detail }}</td>
                </tr>
            </table>
            <form action="/delete" method="post" class="delete-form">
                @csrf
                <input type="hidden" name="id" value="{{ $contact->id }}">
                <button type="submit" class="delete-btn">削除</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection