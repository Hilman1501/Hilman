<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SalesOrderCustomer;
use App\Models\SalesOrderDeliveryOrder;

class SalesOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dummyData = [
            [
                'so_number' => 'SO-2024-001',
                'customer_name' => 'PT. Maju Jaya',
                'item_name' => 'Kursi Kantor Executive',
                'delivery_orders' => ['DO-2024-001', 'DO-2024-002']
            ],
            [
                'so_number' => 'SO-2024-002',
                'customer_name' => 'CV. Sukses Makmur',
                'item_name' => 'Meja Rapat Jati',
                'delivery_orders' => ['DO-2024-003']
            ],
            [
                'so_number' => 'SO-2024-003',
                'customer_name' => 'PT. Cahaya Abadi',
                'item_name' => 'Lemari Arsip 4 Pintu',
                'delivery_orders' => ['DO-2024-004', 'DO-2024-005', 'DO-2024-006']
            ],
            [
                'so_number' => 'SO-2024-004',
                'customer_name' => 'UD. Berkah Jaya',
                'item_name' => 'Kursi Tamu Sofa L',
                'delivery_orders' => ['DO-2024-007']
            ],
            [
                'so_number' => 'SO-2024-005',
                'customer_name' => 'PT. Indo Sejahtera',
                'item_name' => 'Partisi Kantor 3 Panel',
                'delivery_orders' => ['DO-2024-008', 'DO-2024-009']
            ],
            [
                'so_number' => 'SO-2024-006',
                'customer_name' => 'CV. Sentosa Abadi',
                'item_name' => 'Meja Komputer Minimalis',
                'delivery_orders' => ['DO-2024-010']
            ],
            [
                'so_number' => 'SO-2024-007',
                'customer_name' => 'PT. Global Mandiri',
                'item_name' => 'Rak Buku Kayu Jati',
                'delivery_orders' => ['DO-2024-011', 'DO-2024-012']
            ],
            [
                'so_number' => 'SO-2024-008',
                'customer_name' => 'Toko Sumber Rejeki',
                'item_name' => 'Kursi Bar Stainless',
                'delivery_orders' => ['DO-2024-013']
            ],
        ];

        foreach ($dummyData as $data) {
            // Insert ke table sales_order_customers
            SalesOrderCustomer::create([
                'so_number' => $data['so_number'],
                'customer_name' => $data['customer_name'],
            ]);

            // Insert ke table sales_order_delivery_orders (bisa lebih dari 1 DO per SO)
            foreach ($data['delivery_orders'] as $do) {
                SalesOrderDeliveryOrder::create([
                    'so_number' => $data['so_number'],
                    'no_do' => $do,
                ]);
            }
        }
    }
}