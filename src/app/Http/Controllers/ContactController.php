<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * お問い合わせ入力画面（PG01）の表示
     */
    public function index()
    {
        $categories = Category::all();
        return view('index', compact('categories'));
    }
    public function admin()
    {
        $contacts = Contact::with('category')->paginate(7);
        $categories = Category::all();

        return view('admin', compact('contacts', 'categories'));
    }
    /**
     * お問い合わせ確認画面（PG02）の表示
     */
    public function confirm(ContactRequest $request)
    {
        // 入力値の取得
        $contact = $request->only([
            'last_name',
            'first_name',
            'gender',
            'email',
            'tel1',
            'tel2',
            'tel3',
            'address',
            'building',
            'category_id',
            'detail'
        ]);

        // カテゴリー名の取得（確認画面での表示用）
        $category = Category::find($contact['category_id']);
        $contact['category_content'] = $category->content;

        // 確認画面を表示
        return view('confirm', compact('contact'));
    }

    /**
     * お問い合わせ完了処理・DB保存 (FN007)
     */
    public function store(Request $request)
    {
        // 保存データの準備
        $contact = $request->only([
            'category_id',
            'first_name',
            'last_name',
            'gender',
            'email',
            'address',
            'building',
            'detail'
        ]);

        // 電話番号の結合 (FN006)
        $contact['tel'] = $request->tel1 . $request->tel2 . $request->tel3;

        // DBに保存
        Contact::create($contact);

        // サンクスページ（PG03）を表示 (FN009)
        return view('thanks');
    }

    /**
     * 管理画面の表示および検索処理 (PG04, PG05)
     */
    public function search(Request $request)
    {
        $query = Contact::with('category');

        // FN022: キーワード検索（姓、名、フルネーム、メールの部分一致・完全一致）
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $keywordNoSpace = str_replace([' ', '　'], '', $keyword);
            $query->where(function ($q) use ($keyword, $keywordNoSpace) {
                $q->where('first_name', 'like', '%' . $keyword . '%')
                    ->orWhere('last_name', 'like', '%' . $keyword . '%')
                    ->orWhere('email', 'like', '%' . $keyword . '%')
                    // フルネーム検索への対応
                    ->orWhereRaw('CONCAT(last_name, first_name) LIKE ?', ['%' . $keywordNoSpace . '%']);
            });
        }

        // 性別検索 (FN022)
        if ($request->filled('gender') && $request->gender !== '0') {
            $query->where('gender', $request->gender);
        }

        // カテゴリー検索 (FN022)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 日付検索 (FN022)
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // FN021: 取得情報7件ごとにページネーション
        $contacts = $query->paginate(7);
        $categories = Category::all();

        return view('admin', compact('contacts', 'categories'));
    }

    /**
     * お問い合わせ削除機能 (FN026)
     */
    public function destroy(Request $request)
    {
        Contact::find($request->id)->delete();
        return redirect('/admin');
    }
}
