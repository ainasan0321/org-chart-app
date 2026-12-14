<?php

namespace Tests\Feature;

use App\Enums\EmployeeStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();

        // Policyの閲覧権限用に社員データを紐づけ
        Employee::create([
            'user_id' => $this->user->id,
            'employee_code' => 'E9999',
            'name' => 'テスト 管理者',
            'email' => $this->user->email,
            'status' => EmployeeStatus::Active,
            'joined_at' => '2020-04-01',
        ]);
    }

    public function test_部署詳細画面に所属メンバーが表示される(): void
    {
        $department = Department::create(['name' => '営業1課', 'code' => 'SALES-1', 'sort_order' => 1]);
        $otherDept = Department::create(['name' => '開発1課', 'code' => 'DEV-1', 'sort_order' => 2]);
        $position = Position::create(['name' => '課長', 'sort_order' => 1]);

        // 営業1課のメンバー（表示されるべき人）
        $member = Employee::create([
            'employee_code' => 'E0001',
            'name' => '営業 太郎',
            'email' => 'sales@example.com',
            'status' => EmployeeStatus::Active,
            'joined_at' => '2021-04-01',
        ]);
        $member->departmentHistories()->create(['department_id' => $department->id, 'start_date' => '2021-04-01']);
        $member->employeePositions()->create(['position_id' => $position->id, 'start_date' => '2021-04-01']);

        // 他部署のメンバー（表示されないべき人）
        $otherMember = Employee::create([
            'employee_code' => 'E0002',
            'name' => '開発 花子',
            'email' => 'dev@example.com',
            'status' => EmployeeStatus::Active,
            'joined_at' => '2022-04-01',
        ]);
        $otherMember->departmentHistories()->create(['department_id' => $otherDept->id, 'start_date' => '2022-04-01']);

        $response = $this->actingAs($this->user)->get(route('departments.show', $department));

        $response->assertStatus(200);
        $response->assertSee('営業1課');
        $response->assertSee('営業 太郎');
        $response->assertSee('課長');
        $response->assertDontSee('開発 花子');
    }

    public function test_部署別のCSV出力ができる(): void
    {
        $department = Department::create(['name' => '東京営業1課', 'code' => 'SALES-1', 'sort_order' => 1]);

        $member = Employee::create([
            'employee_code' => 'E0001',
            'name' => '鈴木 一郎',
            'email' => 'suzuki@example.com',
            'status' => EmployeeStatus::Resigning,
            'joined_at' => '2020-04-01',
            'retired_at' => '2026-12-31',
        ]);
        $member->departmentHistories()->create(['department_id' => $department->id, 'start_date' => '2020-04-01']);

        $response = $this->actingAs($this->user)->get(route('departments.export', $department));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringContainsString('東京営業1課 メンバー一覧', $content);
        $this->assertStringContainsString('鈴木 一郎', $content);
        $this->assertStringContainsString('退職予定', $content);
    }
}
