<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 暗号化は時間がかかるので、1回だけ計算して使い回す
        $password = Hash::make('password');

        // アカウントがまだない社員の全員に、ログイン用のアカウントを作る
        Employee::whereNull('user_id')->each(function (Employee $employee) use ($password) {
            $user = User::create([
                'name' => $employee->name,
                'email' => $employee->email,
                'password' => $password,
            ]);

            $employee->update(['user_id' => $user->id]);
        });
    }
}
