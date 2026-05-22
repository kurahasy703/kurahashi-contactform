<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // カテゴリーを作成
        $this->call(CategorySeeder::class);

        //次にファクトリを使用して35件のダミーデータを作成
        Contact::factory(35)->create();
    }
}
