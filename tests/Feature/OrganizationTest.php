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

class OrganizationTest extends TestCase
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

    public function test_組織図画面に階層構造と所属社員が表示される(): void
    {
        $hq = Department::create(['name' => '東京本社', 'code' => 'HQ', 'sort_order' => 1]);
        $sales = Department::create(['parent_id' => $hq->id, 'name' => '営業本部', 'code' => 'SALES', 'sort_order' => 1]);
        $pos = Position::create(['name' => '社長', 'sort_order' => 1]);

        $ceo = Employee::create([
            'employee_code' => 'E0001',
            'name' => '山田 太郎',
            'email' => 'yamada@example.com',
            'status' => EmployeeStatus::Active,
            'joined_at' => '2018-04-01',
        ]);
        $ceo->departmentHistories()->create(['department_id' => $hq->id, 'start_date' => '2018-04-01']);
        $ceo->employeePositions()->create(['position_id' => $pos->id, 'start_date' => '2018-04-01']);

        $response = $this->actingAs($this->user)->get(route('organization.index'));

        $response->assertStatus(200);
        $response->assertSee('東京本社');
        $response->assertSee('営業本部');
        $response->assertSee('山田 太郎');
        $response->assertSee('社長');
    }

    public function test_組織図のCSV出力ができる(): void
    {
        $hq = Department::create(['name' => '東京本社', 'code' => 'HQ', 'sort_order' => 1]);
        $sales = Department::create(['parent_id' => $hq->id, 'name' => '営業1課', 'code' => 'SALES-1', 'sort_order' => 1]);

        $emp = Employee::create([
            'employee_code' => 'E0001',
            'name' => '佐藤 花子',
            'email' => 'sato@example.com',
            'status' => EmployeeStatus::Active,
            'joined_at' => '2021-04-01',
        ]);
        $emp->departmentHistories()->create(['department_id' => $sales->id, 'start_date' => '2021-04-01']);

        $response = $this->actingAs($this->user)->get(route('organizations.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringContainsString('組織図', $content);
        $this->assertStringContainsString('東京本社 > 営業1課', $content);
        $this->assertStringContainsString('佐藤 花子', $content);
    }
}
