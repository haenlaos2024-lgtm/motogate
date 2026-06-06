<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';


// Check if receiving data from sales report
if (isset($_POST['certificate_data'])) {
    $postData = json_decode($_POST['certificate_data'], true);
    if ($postData) {
        // Map data from sales report to certificate format
        $certificate = [
            'certificate_no' => 'BTS25-' . str_pad($postData['id'], 7, '0', STR_PAD_LEFT),
            'company' => 'Lanexang Assurance Public Company',
            'contact_general' => '020 98556666',
            'contact_accident' => '1819',
            'name' => $postData['customer_name'],
            'address' => [
                'road' => isset($postData['address']) ? $postData['address'] : 'ຖະໜົນສະເໝີ',
                'unit' => isset($postData['unit']) ? $postData['unit'] : '12',
                'village' => isset($postData['address']) ? explode(' ', $postData['address'])[0] : 'ບ້ານຫ້ວຍສະຫງວນ',
                'district' => isset($postData['address']) ? explode(' ', $postData['address'])[1] : 'ເມືອງໄຊທານີ',
                'province' => isset($postData['address']) ? explode(' ', $postData['address'])[2] : 'ນະຄອນຫຼວງວຽງຈັນ'
            ],
            'phone' => $postData['phone'],
            'email' => isset($postData['email']) ? $postData['email'] : 'customer@example.com',
            'vehicle' => [
                'mark' => 'Toyota',
                'model' => 'Camry',
                'year' => '2023',
                'color' => $postData['vehicle_color'],
                'engine_no' => $postData['engine_number'],
                'chassis_no' => $postData['chassis_number'],
                'plate_no' => $postData['vehicle_plate'],
                'plate_color' => 'ຂຽວ',
                'plate_province' => 'ວຽງຈັນ',
                'power' => isset($postData['vehicle_capacity']) ? $postData['vehicle_capacity'] : '150',
                'seats' => '5',
                'tonnage' => '1.5',
                'type' => $postData['vehicle_type'],
                'usage' => 'ส่วนตัว',
                'contract_type' => 'สัญญาใหม่'
            ],
            'coverage' => [
                'third_party' => 'AB03',
                'driver_passenger' => 'I2',
                'own_damage' => [
                    'declared' => $postData['premium'],
                    'sum_insured' => $postData['premium'],
                    'premium_rate' => '2.5%',
                    'deductible' => '10%'
                ]
            ],
            'dates' => [
                'issue_date' => $postData['created_at'],
                'inception_date' => $postData['start_date'],
                'expiry_date' => $postData['end_date']
            ],
            'premium' => [
                'net_premium' => $postData['premium'],
                'vat' => round($postData['premium'] * 0.05),
                'registration_fee' => '50000',
                'total_premium' => $postData['premium'] + round($postData['premium'] * 0.05) + 50000
            ]
        ];
    }
} else {
    // Sample certificate data
    $certificate = [
    'certificate_no' => 'BTS25-0000001',
    'company' => 'Lanexang Assurance Public Company',
    'contact_general' => '020 98556666',
    'contact_accident' => '1819',
    'name' => 'ສົມສີ ວົງສາລະວົງ',
    'address' => [
        'road' => 'ຖະໜົນສະເໝີ',
        'unit' => '12',
        'village' => 'ບ້ານວັງຊາຍ',
        'district' => 'ເມືອງໄຊທານີ',
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ'
    ],
    'phone' => '020-5551234',
    'email' => 'somsy@example.com',
    'vehicle' => [
        'mark' => 'Toyota',
        'model' => 'Camry',
        'year' => '2023',
        'color' => 'ຂາວ',
        'engine_no' => '1KD987654321',
        'chassis_no' => 'MHK123456789',
        'plate_no' => 'ກຂ 1234',
        'plate_color' => 'ຂຽວ',
        'plate_province' => 'ວຽງຈັນ',
        'power' => '150',
        'seats' => '5',
        'tonnage' => '1.5',
        'type' => ' sedan',
        'usage' => 'ສວນຕົວ',
        'contract_type' => 'ສັນຍາໃໝ່'
    ],
    'coverage' => [
        'third_party' => 'AB03',
        'driver_passenger' => 'I2',
        'own_damage' => [
            'declared' => '2500000',
            'sum_insured' => '2500000',
            'premium_rate' => '2.5%',
            'deductible' => '10%'
        ]
    ],
    'dates' => [
        'issue_date' => '2024-01-10',
        'inception_date' => '2024-01-15',
        'expiry_date' => '2025-01-14'
    ],
    'premium' => [
        'net_premium' => '2500000',
        'vat' => '125000',
        'registration_fee' => '50000',
        'total_premium' => '2675000'
    ]
];
}
?>

<div class="a4-page">
    <div class="certificate-container">
        
        <div class="row align-items-start mb-2">
            <div class="col-8">
                <img src="path/to/lanexang-logo.png" style="height: 60px;">
                <h4 class="mt-2 fw-bold">ໃບຢັ້ງຢືນປະກັນໄພລົດ</h4>
                <h5>MOTOR INSURANCE CERTIFICATE</h5>
            </div>
            <div class="col-4 text-end">
                <div class="cert-no-box">
                    <p class="mb-0 text-danger fw-bold">Certificate No.: <?= $certificate['certificate_no'] ?></p>
                </div>
                <div class="summary-top mt-2">
                    <p>Inception date: <?= date('d/m/Y', strtotime($certificate['dates']['inception_date'])) ?></p>
                    <p>Expiry date: <?= date('d/m/Y', strtotime($certificate['dates']['expiry_date'])) ?></p>
                </div>
            </div>
        </div>

        <div class="section-title">I. ການສະເໜີຂອງຜູ້ໄດ້ຮັບການປະກັນໄພ / Declaration of insured</div>
        <div class="content-row">
            1. ຊື່ ແລະ ນາມສະກຸນ / Name & Surname: <span class="data-field"><?= $certificate['name'] ?></span>
            ສັນຊາດ / Nationality: <span class="data-field"><?= isset($certificate['vehicle']['nationality']) ? $certificate['vehicle']['nationality'] : 'Lao' ?></span>
        </div>
        <div class="content-row">
            ປ້າຍລົດ : <span class="data-field"><?= $certificate['vehicle']['plate_number'] ?></span>
            ຍີ່ຫໍ້ : <span class="data-field"><?= $certificate['vehicle']['brand'] ?></span>
            ລຸ້ນ : <span class="data-field"><?= $certificate['vehicle']['model'] ?></span>
            ປີ : <span class="data-field"><?= $certificate['vehicle']['year'] ?></span>
            ເລກຈັກ : <span class="data-field"><?= $certificate['vehicle']['chassis'] ?></span>
            ເລກຖັງ : <span class="data-field"><?= $certificate['vehicle']['engine'] ?></span>
        </div>
        <div class="content-row">
            ທີ່ຢູ່ / Address: ຖະໜົນ/Rd: <span class="data-field"><?= $certificate['address']['road'] ?></span>   
            ໜ່ວຍ/Unit: <span class="data-field"><?= $certificate['address']['unit'] ?></span> 
            ບ້ານ/Village: <span class="data-field"><?= $certificate['address']['village'] ?></span>
        </div>
        <div class="content-row">
            ເມືອງ/District: <span class="data-field"><?= $certificate['address']['district'] ?></span> 
            ແຂວງ/Province: <span class="data-field"><?= $certificate['address']['province'] ?></span>
        </div>

        <div class="section-title">II. ການຄຸ້ມຄອງ ແລະ ຄ່າທຳນຽມປະກັນໄພ / Insurance coverage and premium</div>
        <table class="table-bordered w-100 main-table">
            <thead>
                <tr>
                    <th>ການຄຸ້ມຄອງ ແລະ ທາງເລືອກ (Coverage and options)</th>
                    <th style="width: 80px;">ຄ່າທຳນຽມ / Basic</th>
                    <th style="width: 80px;">ສ່ວນຫຼຸດ / Discount</th>
                    <th style="width: 100px;">ຄ່າທຳນຽມຕົວຈິງ / Net</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        1. ຄວາມຮັບຜິດຊອບຕໍ່ບຸກຄົນທີສາມ (AB) / Third party liability <br>
                        <span class="checkbox-group">
                            <span class="<?= $certificate['coverage']['third_party'] == 'AB01' ? 'checked' : '' ?>">☐ AB01</span>
                            <span class="<?= $certificate['coverage']['third_party'] == 'AB02' ? 'checked' : '' ?>">☐ AB02</span>
                            <span class="<?= $certificate['coverage']['third_party'] == 'AB03' ? 'checked' : '' ?>">☑ AB03</span>
                        </span>
                    </td>
                    <td class="text-end"><?= number_format($certificate['premium']['net_premium'], 0) ?></td>
                    <td class="text-end">0</td>
                    <td class="text-end"><?= number_format($certificate['premium']['net_premium'], 0) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="row mt-4">
            <div class="col-7">
                <p class="small">ລວມຄ່າທຳນຽມທັງໝົດ / Total premium:</p>
                <h4 class="fw-bold text-success"><?= number_format($certificate['premium']['total_premium'], 0) ?> KIP</h4>
            </div>
            <div class="col-5 text-center">
                <p>Chief Executive Officer</p>
                <div class="signature-space"></div>
                <p class="fw-bold">Phaignaek THAMMANAM</p>
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-4">
            <button class="btn btn-primary btn-lg btn-print" onclick="window.print()">
                <i class="fas fa-print me-2"></i>ພິມໃບຢັ້ງຢືນ
            </button>
        </div>

    </div>
    
</div>


<script>
function exportToPDF() {
    window.print();
}
</script>

<style>
/* CSS สำหรับการจัดหน้า A4 ให้พอดีเป๊ะ */
@media print {
    @page { size: A4; margin: 0; }
    body { margin: 0; padding: 0; }
    .btn-print { display: none; }
}

.a4-page {
    width: 210mm;
    min-height: 297mm;
    padding: 10mm 15mm;
    margin: 10px auto;
    background: white;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    font-size: 10pt;
    line-height: 1.4;
    font-family: 'Phetsarath OT', 'Noto Sans Lao', sans-serif;
}

.section-title {
    background: #f0f0f0;
    padding: 3px 10px;
    font-weight: bold;
    margin: 10px 0;
    border-left: 5px solid #ffcc00;
}

.data-field {
    border-bottom: 1px dotted #000;
    padding: 0 10px;
    font-weight: bold;
    color: #003366;
}

.main-table th, .main-table td {
    border: 1px solid #333;
    padding: 5px;
    vertical-align: top;
}

.checkbox-group span { margin-right: 10px; }
.checked { font-weight: bold; color: blue; }

.signature-space {
    height: 60px;
    border-bottom: 1px solid #000;
    width: 80%;
    margin: 10px auto;
}

/* ปรับระยะห่างสำหรับ Version ใหม่ */
.content-row { margin-bottom: 8px; }
</style>

<?php require_once '../includes/footer.php'; ?>
