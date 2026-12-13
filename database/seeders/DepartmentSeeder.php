<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            ['name' => '東京本社', 'code' => 'HQ', 'children' => [
                ['name' => '東京営業本部', 'code' => 'SALES', 'children' => [
                    ['name' => '東京営業1課', 'code' => 'SALES-1'],
                    ['name' => '東京営業2課', 'code' => 'SALES-2'],
                ]],
                ['name' => '開発本部', 'code' => 'DEV', 'children' => [
                    ['name' => '開発1課', 'code' => 'DEV-1'],
                    ['name' => '開発2課', 'code' => 'DEV-2'],
                ]],
                ['name' => '管理本部', 'code' => 'ADMIN', 'children' => [
                    ['name' => '総務部', 'code' => 'GA'],
                    ['name' => '人事部', 'code' => 'HR'],
                    ['name' => '業務部', 'code' => 'BUS'],
                ]],
            ]],
            ['name' => '大阪支店', 'code' => 'OSAKA', 'children' => [
                ['name' => '大阪営業課', 'code' => 'OSAKA-1'],
                ['name' => '大阪業務課', 'code' => 'OSAKA-2'],
            ]],
            ['name' => '福岡支店', 'code' => 'FUKUOKA', 'children' => [
                ['name' => '福岡営業課', 'code' => 'FUKUOKA-1'],
                ['name' => '福岡業務課', 'code' => 'FUKUOKA-2'],
            ]],
            ['name' => '名古屋支店', 'code' => 'NAGOYA', 'children' => [
                ['name' => '名古屋営業課', 'code' => 'NAGOYA-1'],
                ['name' => '名古屋業務課', 'code' => 'NAGOYA-2'],
            ]],
            ['name' => '仙台支店', 'code' => 'SENDAI', 'children' => [
                ['name' => '仙台営業課', 'code' => 'SENDAI-1'],
                ['name' => '仙台業務課', 'code' => 'SENDAI-2'],
            ]],
        ];

        $this->createNodes($tree, null);
    }

    private function createNodes(array $nodes, ?string $parentId): void
    {
        foreach ($nodes as $index => $node) {
            $department = Department::create([
                'parent_id' => $parentId,
                'name' => $node['name'],
                'code' => $node['code'],
                'sort_order' => $index,
            ]);

            $this->createNodes($node['children'] ?? [], $department->id);
        }
    }
}
