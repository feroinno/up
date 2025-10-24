<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupsTableSeeder extends Seeder
{
    public function run()
    {
        $groups = [
            ['name' => 'ИТ-101'],
            ['name' => 'ИТ-102'],
            ['name' => 'МАТ-201'],
            ['name' => 'ФИЗ-301'],
            ['name' => 'ХИМ-401'],
            ['name' => 'БИО-501'],
            ['name' => 'ЛИТ-601'],
            ['name' => 'ИСТ-701'],
        ];

        foreach ($groups as $group) {
            Group::create($group);
        }
    }
}
