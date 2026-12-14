<?php

use Illuminate\Database\Seeder;

class prefecturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $testdata = [
            [
                'pref'=>'茨城',
                'city'=>'水戸'
            ],
            [
                'pref'=>'栃木',
                'city'=>'宇都宮'
            ],
            [
                'pref'=>'群馬',
                'city'=>'前橋'
            ],
            [
                'pref'=>'埼玉',
                'city'=>'さいたま'
            ],
            [
                'pref'=>'千葉',
                'city'=>'千葉'
            ],
            [
                'pref'=>'東京',
                'city'=>'新宿'
            ],
            [
                'pref'=>'神奈川',
                'city'=>'横浜'
            ],
        ];
        DB::table('prefectures')->insert($testdata);
    }
    
}
