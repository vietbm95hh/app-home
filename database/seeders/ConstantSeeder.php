<?php

namespace Database\Seeders;

use App\Models\ConstantsModel;
use App\Utils\Constant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConstantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        //
        $rows = collect(Constant::$getStatusList)
            ->map(fn ($item, $key) => [
                'uuid'        => (string) \Illuminate\Support\Str::uuid(),
                'code'         => $key,
                'value'       => $item[1],
                'created_by' => 'seeding',
                'updated_by' => 'seeding',
                'created_at'  => $now,
                'updated_at'  => $now,
            ])
            ->values()
            ->all();

        // Cách 1: insert 1 lần (nhanh) — nhưng nếu key đã tồn tại sẽ lỗi duplicate
        // UtilsConstant::query()->insert($rows);

        // Cách 2 (khuyến nghị): upsert — chạy lại nhiều lần không lỗi
        ConstantsModel::query()->upsert(
            $rows,
            ['code'],                                    // unique columns
            ['value', 'updated_at']      // columns update khi trùng
        );
    }
}
