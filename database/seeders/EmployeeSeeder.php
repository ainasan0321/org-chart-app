<?php

namespace Database\Seeders;

use App\Enums\EmployeeStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    // 社員コードの連番用
    private int $number = 0;

    public function run(): void
    {
        $departments = Department::all()->keyBy('code');
        $positions = Position::all()->keyBy('name');

        // 昇進の道筋
        $career = ['一般', '主任', '係長', '課長', '次長', '部長'];

        // 4つの支店コード
        $branchCodes = ['OSAKA', 'FUKUOKA', 'NAGOYA', 'SENDAI'];

        // 本社:社長、相談役、専務、取締役3人
        foreach(['社長', '相談役', '専務', '取締役', '取締役', '取締役'] as $name) {
            $this->createExecutive($departments['HQ'], $positions[$name]);
        }

        // 各本部:取締役2人、次長1人(次長は一般から4回昇進した履歴つき)
        foreach(['SALES', 'DEV', 'ADMIN'] as $code) {
            $this->createExecutive($departments[$code], $positions['取締役']);
            $this->createExecutive($departments[$code], $positions['取締役']);
            $this->createCareerEmployee($departments[$code], $positions, $career, 4);
        }

        // 各支店:部長1人
        foreach ($branchCodes as $code) {
            $this->createExecutive($departments[$code], $positions['部長']);
        }

        // 課・部の社員60人(部署は順番に割り当てて、全部署に人が入るようにする)
        $leafDepartments = Department::whereDoesntHave('children')
            ->orderBy('code')->get()->values();

        // 昇進回数(0=一般のまま、3=課長まで)
        $stepList = [0, 0, 0, 0, 1, 1, 2, 3];

        $staff = collect();
        for ($i = 0; $i < 60; $i++) {
            $staff->push($this->createCareerEmployee(
                $leafDepartments[$i % $leafDepartments->count()],
                $positions,
                $career,
                $stepList[$i % count($stepList)],
            ));
        }

        // 兼務(現在の部署が2つ): 先頭の3人
        foreach ($staff->slice(0, 3) as $employee) {
            $current = $employee->departmentHistories()->first()->department_id;

            $employee->departmentHistories()->create([
                'department_id' => $leafDepartments->where('id', '!=', $current)->random()->id,
                'start_date' => now()->subMonths(6),
                'change_reason' => '兼務',
            ]);
        }

        // 異動歴(過去の所属あり): 次の3人
        foreach ($staff->slice(3, 3) as $employee) {
            $old = $employee->departmentHistories()->first();
            $old->update(['end_date' => now()->subYear()]);

            $employee->departmentHistories()->create([
                'department_id' => $leafDepartments->where('id', '!=', $old->department_id)->random()->id,
                'start_date' => now()->subYear(),
                'change_reason' => '異動',
            ]);
        }

        // 退職予定(2ヶ月後に退職予定): 6~7番目の2人
        foreach($staff->slice(6, 2) as $employee) {
            $employee->update([
                'status' => EmployeeStatus::Resigning,
                'retired_at' => now()->addMonths(2),
            ]);
        }

        // 退職済（3ヶ月前に退職・履歴にも終了日を入れる）: 10〜11番目の2人
        foreach ($staff->slice(10, 2) as $employee) {
            $retiredDate = now()->subMonths(3);
            $employee->update([
                'status' => EmployeeStatus::Retired,
                'retired_at' => $retiredDate,
            ]);
            $employee->currentDepartmentHistories()->update(['end_date' => $retiredDate]);
            $employee->currentEmployeePositions()->update(['end_date' => $retiredDate]);
        }

        // 休職中,産休: 8番目・9番目の人
        $staff[8]->update(['status' => EmployeeStatus::Leave]);
        $staff[9]->update(['status' => EmployeeStatus::MaternityLeave]);

        // デモアカウントの社員(READMEに載せる)
        $this->createCareerEmployee($departments['HR'], $positions, $career, 3)
            ->update([
                'name' => '人事 太郎',
                'email' => 'hr@example.com',
            ]);

        $this->createCareerEmployee($departments['SALES-1'], $positions, $career, 0)
            ->update([
                'name' => '営業 花子',
                'email' => 'staff@example.com',
            ]);
    }

    // 社員を1人作り、所属部署の履歴をつける
    private function createEmployee(Department $department, Carbon $joinedAt): Employee
    {
        $this->number++;

        $employee = Employee::create([
            'employee_code' => sprintf('E%04d', $this->number),
            'name' => fake('ja_JP')->name(),
            'email' => fake()->unique()->safeEmail(),
            'status' => EmployeeStatus::Active,
            'joined_at' => $joinedAt,
        ]);

        $employee->departmentHistories()->create([
            'department_id' => $department->id,
            'start_date' => $joinedAt,
        ]);

        return $employee;
    }

    // 役員(取締役など): 役職は1つだけ
    private function createExecutive(Department $department, Position $position): Employee
    {
        $employee = $this->createEmployee(
            $department,
            now()->subYears(fake()->numberBetween(5, 15)),
        );

        $employee->employeePositions()->create([
            'position_id' => $position->id,
            'start_date' => $employee->joined_at,
        ]);

        return $employee;
    }

    private function createCareerEmployee(
        Department $department,
        Collection $positions,
        array $career,
        int $steps,
    ): Employee {
        // 昇進が多い人ほど入社を古くする(2年ごとに昇進する想定)
        $joinedAt = $steps > 0
            ? now()->subYears($steps * 2 + 1)
            : now()->subYears(fake()->numberBetween(2, 10));

        $employee = $this->createEmployee($department, $joinedAt);

        $baseDate = Carbon::parse($employee->joined_at);

        for ($k = 0; $k <= $steps; $k++) {
            $employee->employeePositions()->create([
                'position_id' => $positions[$career[$k]]->id,
                'start_date' => $baseDate->copy()->addYears($k * 2),
                'end_date' => $k < $steps
                    ? $baseDate->copy()->addYears(($k + 1) * 2)
                    : null,
            ]);
        }

        return $employee;
    }
}
