<?php

namespace Tests\Feature;

use App\Enums\EmployeeStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    private Department $hrDept;
    private Department $salesDept;
    private User $hrUser;
    private Employee $hrEmployee;
    private User $staffUser;
    private Employee $staffEmployee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hrDept = Department::create(['name' => '人事部', 'code' => 'HR', 'sort_order' => 1]);
        $this->salesDept = Department::create(['name' => '営業1課', 'code' => 'SALES-1', 'sort_order' => 2]);

        // 1. 人事部ユーザー
        $this->hrUser = User::factory()->create(['email' => 'hr@example.com']);
        $this->hrEmployee = Employee::create([
            'user_id' => $this->hrUser->id,
            'employee_code' => 'E9001',
            'name' => '人事 管理者',
            'email' => 'hr@example.com',
            'status' => EmployeeStatus::Active,
            'joined_at' => '2020-04-01',
        ]);
        $this->hrEmployee->departmentHistories()->create([
            'department_id' => $this->hrDept->id,
            'start_date' => '2020-04-01',
        ]);

        $this->hrEmployee->departmentHistories()->create([
            'department_id' => $this->hrDept->id,
            'start_date' => '2020-04-01',
        ]);

        // 2. 一般社員ユーザー（営業1課）
        $this->staffUser = User::factory()->create(['email' => 'staff@example.com']);
        $this->staffEmployee = Employee::create([
            'user_id' => $this->staffUser->id,
            'employee_code' => 'E9002',
            'name' => '一般 社員',
            'email' => 'staff@example.com',
            'status' => EmployeeStatus::Active,
            'joined_at' => '2022-04-01',
        ]);
        $this->staffEmployee->departmentHistories()->create([
            'department_id' => $this->salesDept->id,
            'start_date' => '2022-04-01',
        ]);
    }

    public function test_未ログイン時はログイン画面にリダイレクトされる(): void
    {
        $response = $this->get(route('employees.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_ログイン時は社員一覧画面が表示される(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('employees.index'));

        $response->assertStatus(200);
        $response->assertSee('社員一覧');
    }

    public function test_名前・部署・役職・ステータスで複合検索ができる(): void
    {
        $posManager = Position::create(['name' => '課長', 'sort_order' => 1]);
        $posMember = Position::create(['name' => '一般', 'sort_order' => 2]);

        // 検索ヒット対象（営業1課・課長・退職予定）
        $target = Employee::create([
            'employee_code' => 'E0001',
            'name' => '山田 太郎',
            'email' => 'yamada@example.com',
            'status' => EmployeeStatus::Resigning,
            'joined_at' => '2020-04-01',
            'retired_at' => '2026-12-31',
        ]);
        $target->departmentHistories()->create(['department_id' => $this->salesDept->id, 'start_date' => '2020-04-01']);
        $target->employeePositions()->create(['position_id' => $posManager->id, 'start_date' => '2020-04-01']);

        // 検索対象外（人事部・一般・在籍）
        $deptDev = Department::create(['name' => '開発1課', 'code' => 'DEV-1', 'sort_order' => 3]);
        $other = Employee::create(
            [
                'employee_code' => 'E0002',
                'name' => '佐藤 花子',
                'email' => 'sato@example.com',
                'status' => EmployeeStatus::Active,
                'joined_at' => '2022-04-01',
            ]
        );
        $other->departmentHistories()->create(['department_id' => $deptDev->id, 'start_date' => '2022-04-01']);
        $other->employeePositions()->create(['position_id' => $posMember->id, 'start_date' => '2022-04-01']);

        $response = $this->actingAs($this->staffUser)->get(route('employees.index', [
            'name' => '山田',
            'department_name' => '営業',
            'position_id' => $posManager->id,
            'status' => EmployeeStatus::Resigning->value,
        ]));

        $response->assertStatus(200);
        $response->assertSee('山田 太郎');
        $response->assertDontSee('佐藤 花子');
    }

    public function test_社員一覧のCSV出力ができる(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('employees.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringContainsString('社員一覧', $content);
        $this->assertStringContainsString('人事 管理者', $content);
    }

    public function test_人事部は新規登録画面の表示と社員登録ができる(): void
    {
        $pos = Position::create(['name' => '一般', 'sort_order' => 1]);

        $this->actingAs($this->hrUser)
            ->get(route('employees.create'))
            ->assertStatus(200);

        $response = $this->actingAs($this->hrUser)->post(route('employees.store'), [
            'employee_code' => 'E0003',
            'name' => '新規 社員',
            'email' => 'new@example.com',
            'status' => EmployeeStatus::Active->value,
            'joined_at' => '2026-04-01',
            'department_id' => $this->salesDept->id,
            'position_id' => $pos->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('employees', ['employee_code' => 'E0003']);
    }

    public function test_一般社員は新規登録画面にアクセスすると403になる(): void
    {
        $this->actingAs($this->staffUser)
            ->get(route('employees.create'))
            ->assertStatus(403);
    }

    public function test_本人は自分の詳細画面で名前とメールアドレスを変更できる(): void
    {
        $this->actingAs($this->staffUser)
            ->get(route('employees.show', $this->staffEmployee))
            ->assertStatus(200);

        $response = $this->actingAs($this->staffUser)->put(route('employees.update', $this->staffEmployee), [
            'employee_code' => $this->staffEmployee->employee_code,
            'name' => 'テスト 管理者（変更後）',
            'email' => 'updated@example.com',
            'status' => EmployeeStatus::Active->value,
            'joined_at' => '2020-04-01',
        ]);

        $response->assertRedirect(route('employees.show', $this->staffEmployee));
        $this->assertDatabaseHas('employees', [
            'id' => $this->staffEmployee->id,
            'name' => 'テスト 管理者（変更後）',
            'email' => 'updated@example.com',
        ]);
    }
}
