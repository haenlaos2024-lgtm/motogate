<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// Vehicle Data with detailed information
// ໂຄງສ້າງຂໍ້ມູນລົດ - ຕົວຢ່າງຟິລດ໌ທີ່ຕ້ອງມີ:
// id, owner_name, owner_phone, brand, model, year, color, type, 
// plate_no, plate_type, province, engine_no, chassis_no, 
// reg_date, tax_expiry, insurance_expiry, last_inspection, next_inspection, status
$vehicle_data = [
    // 1. ປ້າຍເຫຼືອງ ຕົວອັກສອນດຳ (ກນ) - ລົດສ່ວນບຸກຄົນ/ເອກະຊົນ
    [
        'id' => 1,
        'owner_name' => 'ສອນໄຊ ສຸກກະທຳ',
        'owner_phone' => '+856 20 1234 5678',
        'brand' => 'HONDA',
        'model' => 'Click 125i',
        'year' => 2023,
        'color' => 'ຂາວ',
        'type' => 'ລົດຈັກ',
        'plate_no' => '1234',
        'plate_type' => 'ກນ',  // ປ້າຍເຫຼືອງ ຕົວດຳ - ສ່ວນບຸກຄົນ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => 'JF59E-1234567',
        'chassis_no' => 'MLHJC5148N5001234',
        'reg_date' => '2023-03-15',
        'tax_expiry' => '2026-03-15',
        'insurance_expiry' => '2026-03-15',
        'last_inspection' => '2025-03-10',
        'next_inspection' => '2026-03-10',
        'status' => 'active'
    ],
    // 2. ປ້າຍນ້ຳເງິນ ຕົວອັກສອນຂາວ (ກຊ) - ລົດບໍລິຫານລັດ (ລົດຫຼວງ)
    [
        'id' => 2,
        'owner_name' => 'ກະຊວງການເງິນ',
        'owner_phone' => '+856 21 123456',
        'brand' => 'TOYOTA',
        'model' => 'Camry',
        'year' => 2023,
        'color' => 'ດຳ',
        'type' => 'ລົດເກັງ',
        'plate_no' => '1234',
        'plate_type' => 'ກຊ',  // ປ້າຍນ້ຳເງິນ ຕົວຂາວ - ບໍລິຫານລັດ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => '2.5L-HYBRID-1234',
        'chassis_no' => 'JTNB29HK50J123456',
        'reg_date' => '2023-05-20',
        'tax_expiry' => '2026-05-20',
        'insurance_expiry' => '2026-05-20',
        'last_inspection' => '2025-05-15',
        'next_inspection' => '2026-05-15',
        'status' => 'active'
    ],
    // 3. ປ້າຍແດງ ຕົວອັກສອນຂາວ ມີຂີດລາງ (ປກສ) - ລົດປ້ອງກັນຄວາມສະຫງົບ (ຕຳຫຼວດ)
    [
        'id' => 3,
        'owner_name' => 'ກະຊວງປ້ອງກັນຄວາມສະຫງົບ',
        'owner_phone' => '+856 21 765432',
        'brand' => 'FORD',
        'model' => 'Ranger',
        'year' => 2022,
        'color' => 'ຂາວ',
        'type' => 'ລົດກະບະ',
        'plate_no' => '4567',
        'plate_type' => 'ປກສ',  // ປ້າຍແດງ ຕົວຂາວ - ປ້ອງກັນຄວາມສະຫງົບ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => '2.0L-ECOBOOST-4567',
        'chassis_no' => 'MNBFXXMA0LW456789',
        'reg_date' => '2022-08-10',
        'tax_expiry' => '2026-08-10',
        'insurance_expiry' => '2026-08-10',
        'last_inspection' => '2025-08-05',
        'next_inspection' => '2026-08-05',
        'status' => 'active'
    ],
    // 4. ປ້າຍແດງ ຕົວອັກສອນຂາວ (ກທ) - ລົດກອງທັບ (ທະຫານ)
    [
        'id' => 4,
        'owner_name' => 'ກະຊວງປ້ອງກັນປະເທດ',
        'owner_phone' => '+856 21 543210',
        'brand' => 'TOYOTA',
        'model' => 'Land Cruiser',
        'year' => 2021,
        'color' => 'ຂຽວ',
        'type' => 'SUV',
        'plate_no' => '0000',
        'plate_type' => 'ກທ',  // ປ້າຍແດງ ຕົວຂາວ - ກອງທັບ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => '1GD-FTV-0000000',
        'chassis_no' => 'JTEBH3FJ10K000000',
        'reg_date' => '2021-03-01',
        'tax_expiry' => '2026-03-01',
        'insurance_expiry' => '2026-03-01',
        'last_inspection' => '2025-02-25',
        'next_inspection' => '2026-02-25',
        'status' => 'active'
    ],
    // 5. ປ້າຍຂາວ ຕົວອັກສອນຟ້າ (ສທ) - ລົດສະຖາທູດ (ທູດານຸທູດ)
    [
        'id' => 5,
        'owner_name' => 'Embassy of Japan',
        'owner_phone' => '+856 21 987654',
        'brand' => 'TOYOTA',
        'model' => 'Alphard',
        'year' => 2023,
        'color' => 'ຂາວ',
        'type' => 'Van',
        'plate_no' => '00-00',
        'plate_type' => 'ສທ',  // ປ້າຍຂາວ ຕົວຟ້າ - ສະຖາທູດ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => '2.5L-HYBRID-9999',
        'chassis_no' => 'JTMCY2AF0P0123456',
        'reg_date' => '2023-04-15',
        'tax_expiry' => '2026-04-15',
        'insurance_expiry' => '2026-04-15',
        'last_inspection' => '2025-04-10',
        'next_inspection' => '2026-04-10',
        'status' => 'active'
    ],
    // 6. ປ້າຍເຫຼືອງ ຕົວອັກສອນຟ້າອ່ອນ (ກກ) - ລົດສ່ວນບຸກຄົນຕ່າງດ້າວ
    [
        'id' => 6,
        'owner_name' => 'John Doe',
        'owner_phone' => '+856 21 222333',
        'brand' => 'TOYOTA',
        'model' => 'Hilux',
        'year' => 2023,
        'color' => 'ຂາວ',
        'type' => 'ລົດກະບະ',
        'plate_no' => '0000',
        'plate_type' => 'ກກ',  // ປ້າຍເຫຼືອງ ຕົວຟ້າອ່ອນ - ລົດສ່ວນບຸກຄົນຕ່າງດ້າວ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => '2.8L-D4D-2222',
        'chassis_no' => 'LNBM3AK30K2222222',
        'reg_date' => '2023-07-01',
        'tax_expiry' => '2026-07-01',
        'insurance_expiry' => '2026-07-01',
        'last_inspection' => '2025-06-25',
        'next_inspection' => '2026-06-25',
        'status' => 'active'
    ],
    // 7. ປ້າຍຂາວ ຕົວອັກສອນນ້ຳເງິນເຂັ້ມ (ຂຕ) - ລົດຊາວຕ່າງດ້າວອົງການລະຫວ່າງປະເທດ
    [
        'id' => 7,
        'owner_name' => 'United Nations',
        'owner_phone' => '+856 21 888999',
        'brand' => 'HONDA',
        'model' => 'CR-V',
        'year' => 2023,
        'color' => 'ຂຽວ',
        'type' => 'SUV',
        'plate_no' => '246',
        'plate_type' => 'ຂຕ',  // ປ້າຍຂາວ ຕົວນ້ຳເງິນເຂັ້ມ - ອົງການລະຫວ່າງປະເທດ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => 'R20Z1-7777',
        'chassis_no' => 'MRMEF9843PC777777',
        'reg_date' => '2023-09-01',
        'tax_expiry' => '2026-09-01',
        'insurance_expiry' => '2026-09-01',
        'last_inspection' => '2025-08-25',
        'next_inspection' => '2026-08-25',
        'status' => 'active'
    ],
    // 8. ປ້າຍຂາວ ຕົວອັກສອນຟ້າອ່ອນ (ກມ) - ລົດບໍລິສັດ/ທຸລະກິດ (ຮ່ວມທຸນ)
    [
        'id' => 8,
        'owner_name' => 'ບໍລິສັດລາວ-ຈີນ ຮ່ວມທຸນ',
        'owner_phone' => '+856 21 777888',
        'brand' => 'NISSAN',
        'model' => 'Navara',
        'year' => 2023,
        'color' => 'ດຳ',
        'type' => 'ລົດກະບະ',
        'plate_no' => '0000',
        'plate_type' => 'ກມ',  // ປ້າຍຂາວ ຕົວຟ້າອ່ອນ - ຮ່ວມທຸນ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => 'YD25DDTi-3333',
        'chassis_no' => 'NTN50ADKJ0A333333',
        'reg_date' => '2023-10-01',
        'tax_expiry' => '2026-10-01',
        'insurance_expiry' => '2026-10-01',
        'last_inspection' => '2025-09-25',
        'next_inspection' => '2026-09-25',
        'status' => 'active'
    ],// 9. ປ້າຍຂາວ ພື້ນຫຼັງຂາວ ຕົວອັກສອນສີຟ້າ (ສປຊ) - ລົດອົງການສະຫະປະຊາຊາດ (UN)
    [
        'id' => 9,
        'owner_name' => 'UNICEF Laos',
        'owner_phone' => '+856 21 555777',
        'brand' => 'TOYOTA',
        'model' => 'Land Cruiser',
        'year' => 2023,
        'color' => 'ຂາວ',
        'type' => 'SUV',
        'plate_no' => '255',
        'plate_type' => 'ສປຊ',  // ປ້າຍຂາວ ພື້ນຫຼັງຂາວ ຕົວອັກສອນສີຟ້າ - ອົງການສະຫະປະຊາຊາດ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => '2.8L-D4D-9999',
        'chassis_no' => 'JTMBJ3VJ80J999999',
        'reg_date' => '2023-11-01',
        'tax_expiry' => '2026-11-01',
        'insurance_expiry' => '2026-11-01',
        'last_inspection' => '2025-10-25',
        'next_inspection' => '2026-10-25',
        'status' => 'active'
    ],
    
    // 10. ປ້າຍຂາວ ຕົວອັກສອນດຳ (ບສ) - ລົດບໍລິສັດ/ທຸລະກິດ 100%
    [
        'id' => 10,
        'owner_name' => 'Company Name',
        'owner_phone' => '+856 21 500000',
        'brand' => 'TOYOTA',
        'model' => 'Land Cruiser',
        'year' => 2023,
        'color' => 'ຂາວ',
        'type' => 'SUV',
        'plate_no' => '5896',
        'plate_type' => 'ບສ',  // ປ້າຍຂາວ ຕົວດຳ - ລົດບໍລິສັດ/ທຸລະກິດ
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'engine_no' => '2.8L-D4D-9999',
        'chassis_no' => 'JTMBJ3VJ80J999999',
        'reg_date' => '2023-11-01',
        'tax_expiry' => '2025-11-01',
        'insurance_expiry' => '2025-11-01',
        'last_inspection' => '2025-10-25',
        'next_inspection' => '2025-10-25',
        'status' => 'active'
    ],
];

// Filter logic
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_year = isset($_GET['year']) ? $_GET['year'] : '';

$filtered = $vehicle_data;
if ($search) {
    $s = strtolower($search);
    $filtered = array_filter($filtered, function($v) use ($s) {
        return strpos(strtolower($v['owner_name']), $s) !== false ||
               strpos(strtolower($v['plate_no']), $s) !== false ||
               strpos(strtolower($v['plate_type']), $s) !== false ||
               strpos(strtolower($v['brand']), $s) !== false ||
               strpos(strtolower($v['model']), $s) !== false;
    });
}
if ($filter_type) {
    $filtered = array_filter($filtered, function($v) use ($filter_type) {
        return $v['type'] === $filter_type;
    });
}
if ($filter_status) {
    $filtered = array_filter($filtered, function($v) use ($filter_status) {
        return $v['status'] === $filter_status;
    });
}
if ($filter_year) {
    $filtered = array_filter($filtered, function($v) use ($filter_year) {
        return $v['year'] == $filter_year;
    });
}

// Stats
$total_vehicles = count($vehicle_data);
$active_count = count(array_filter($vehicle_data, function($v) { return $v['status'] === 'active'; }));
$warning_count = count(array_filter($vehicle_data, function($v) { return $v['status'] === 'warning'; }));

$page_title = 'ຂໍ້ມູນພາຫະນະ - MotoGate';

// Helper function to calculate days until expiry
function daysUntil($date) {
    $today = new DateTime();
    $expiry = new DateTime($date);
    $diff = $today->diff($expiry);
    return $diff->days;
}

/**
 * ຟັງຊັນການສະແດງຊື່ແຂວງ (10 ປະເພດ)
 * ບາງປະເພດບໍ່ສະແດງຊື່ແຂວງ
 */
function DisplayProvince($plateType, $provinceName) {
    // ປ້າຍທີ່ບໍ່ຕ້ອງສະແດງຊື່ແຂວງ (ລັດຖະບານ, ທີ່ການ, ຕຳຫຼວດ, ກອງທັບ, ສາກົນ)
    $noProvincePlates = ['ປກສ', 'ກທ', 'ຂຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1', '1ສ'];
    
    if (in_array($plateType, $noProvincePlates)) {
        return "";
    }
    
    // ຖ້າເປັນປ້າຍອື່ນ ໃຫ້ສະແດງຊື່ແຂວງ
    return $provinceName;
}

/**
 * ຟັງຊັນກໍານົດສີປ້າຍທະບຽນຕາມປະເພດ (10 ປະເພດ)
 * ກັບຄືນຊັ້ນ CSS ທີ່ເໝາະສົມ
 */
function GetPlateColorClass($plateType) {
    switch ($plateType) {
        // 1. ປ້າຍເຫຼືອງ (ຂໍ, ກນ) - ປ້າຍທົ່ວໄປ/ສ່ວນຕົວ (Yellow - General Private)
        case 'ຂ':
        case 'ຂໍ':
        case 'ຂ2':
        case 'ຂ3':
        case 'ຂ4':
        case 'ກນ':  // ປ້າຍເຫຼືອງ ຕົວດຳ - ສ່ວນບຸກຄົນ
            return 'plate-yellow';
        
        // 2. ປ້າຍເຫຼືອງ (ກຄ, etc.) - ລົດໂດຍສານສາທາລະນະ (Yellow Green Text - Public Transport)
        case 'ກຄ':
        case 'ກຍ':
        case 'ກດ':
        case 'ກບ':
        case 'ກປ':
        case 'ດຂ':
        case 'ດຄ':
        case 'ດຍ':
        case 'ດດ':
        case 'ດທ':
            return 'plate-yellow-green';
        
        // 3. ປ້າຍນ້ຳເງິນ - ລັດຖະບານ/ບໍລິຫານລັດ (Blue - Government Admin)
        case 'ກຊ':
            return 'plate-blue';
        
        // 4. ປ້າຍຂາວ - ບໍລິສັດ 100% (White - Company 100%)
        case 'ບຈ':
        case 'ກກ':  // ປ້າຍຂາວ ຕົວດຳ - ບໍລິສັດ
            return 'plate-yellow-blue';
        
        // 4.1. ປ້າຍຂາວ ຕົວອັກສອນນ້ຳເງິນເຂັ້ມ (ຂຕ) - ອົງການລະຫວ່າງປະເທດ
        case 'ຂຕ':
            return 'plate-white-darkblue';
        
        // 4.2. ປ້າຍຂາວ ຕົວອັກສອນຟ້າອ່ອນ (ກມ) - ບໍລິສັດຮ່ວມທຸນ
        case 'ກມ':
            return 'plate-white-lightblue';
        
        // 3. ປ້າຍຟ້າ - ລັດຖະບານ/ຕໍາຫຼວດ (Blue - Government/Police)
        case 'ຕຊ':
        case 'ສຕ':
            return 'plate-blue';
        
        // 4. ປ້າຍຂາວ - ບໍລິສັດ 100% (White - Company 100%)
        case 'ບຈ':
        case 'ບສ':  // ປ້າຍຂາວ ຕົວດຳ - ລົດບໍລິສັດ/ທຸລະກິດ
            return 'plate-white';
        
        // 4. ປ້າຍແດງ ຕົວຂາວ ມີຂີດລາງ (ປກສ) - ປ້ອງກັນຄວາມສະຫງົບ/ຕຳຫຼວດ
        case 'ປກສ':
            return 'plate-red-underline';
        
        // 5. ປ້າຍແດງ - ປ້ອງກັນຄວາມສະຫງົບ/ກອງທັບ (Red - Military/Police Special)
        case 'ປກ':
        case 'ປຕ':
        case 'ກສ':
        case 'ກທ':  // ປ້າຍແດງ - ກອງທັບ
            return 'plate-red';
        
        // 6. ປ້າຍແດງ - ຊົ່ວຄາວ/ສົ່ງອອກ (Red - Temporary/Export)
        case 'ປທສ':
        case 'ສສ':
            return 'plate-red-temp';
        
        // 7. ປ້າຍຂາວ - 2 ຖ (White with Blue Border - Public Official)
        case '2ຖ':
        case 'ຖ2':
            return 'plate-white-blue';
        
        // 8. ປ້າຍຂາວ - ສ່ວນຕົວ 1% (White - Private 1%)
        case 'ສ1':
        case '1ສ':
            return 'plate-white-1percent';
        
        // 9. ປ້າຍຂາວ/ຟ້າ - ສບທ (White/Blue - ASEAN/International)
        case 'ສບທ':
        case 'ສກ':
            return 'plate-asean';
        
        // 10. ປ້າຍຟ້າ/ຂາວ - ສປ (Blue/White - Diplomatic)
        case 'ສທ':
        case 'ສປຊ':
            return 'plate-diplomat';
        
        // Default: ປ້າຍເຫຼືອງ
        default:
            return 'plate-yellow';
    }
}
?>

<style>
/* ===== 10 ປະເພດສີປ້າຍທະບຽນ ===== */

/* Base plate styles */
.plate-badge {
    border: 2px solid #333;
    border-radius: 8px;
    padding: 8px 15px;
    display: inline-block;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    min-width: 90px;
    min-height: 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

/* 1. ປ້າຍເຫຼືອງ (ຂໍ, ກນ) - ປ້າຍທົ່ວໄປ/ສ່ວນຕົວ */
.plate-badge.plate-yellow {
    background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%);
    border-color: #333;
}
.plate-badge.plate-yellow .plate-province,
.plate-badge.plate-yellow .plate-number {
    color: #000;
}

/* 2. ປ້າຍເຫຼືອງ (ກຄ, etc.) - ລົດໂດຍສານສາທາລະນະ (ຕົວອັກສອນສີຂຽວ) */
.plate-badge.plate-yellow-green {
    background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%);
    border-color: #333;
}
.plate-badge.plate-yellow-green .plate-province {
    color: #000;
}
.plate-badge.plate-yellow-green .plate-number {
    color: #16a34a; /* ຂຽວ */
}

/* 2.1. ປ້າຍເຫຼືອງ ຕົວອັກສອນຟ້າອ່ອນ (ກກ) - ລົດສ່ວນບຸກຄົນຕ່າງດ້າວ */
.plate-badge.plate-yellow-blue {
    background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%);
    border-color: #60a5fa;
}
.plate-badge.plate-yellow-blue .plate-province,
.plate-badge.plate-yellow-blue .plate-number {
    color: #60a5fa; /* ຟ້າອ່ອນ */
}

/* 3. ປ້າຍຟ້າ - ລັດຖະບານ/ບໍລິຫານລັດ (ພື້ນຫຼັງຟ້າ ຕົວອັກສອນຂາວ) */
.plate-badge.plate-blue {
    background: linear-gradient(135deg, #1e3a8a 0%, #1e3a8a 100%);
    border-color: #1e3a8a;
}
.plate-badge.plate-blue .plate-province,
.plate-badge.plate-blue .plate-number {
    color: #ffffff;
}

/* 4. ປ້າຍຂາວ - ບໍລິສັດ 100% (ພື້ນຫຼັງຂາວ ຕົວອັກສອນດຳ) */
.plate-badge.plate-white {
    background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
    border-color: #333;
}
.plate-badge.plate-white .plate-province,
.plate-badge.plate-white .plate-number {
    color: #000;
}

/* 4.1. ປ້າຍຂາວ ຕົວອັກສອນນ້ຳເງິນເຂັ້ມ (ຂຕ) - ອົງການລະຫວ່າງປະເທດ */
.plate-badge.plate-white-darkblue {
    background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
    border-color: #1e3a8a;
}
.plate-badge.plate-white-darkblue .plate-province,
.plate-badge.plate-white-darkblue .plate-number {
    color: #1e3a8a; /* ນ້ຳເງິນເຂັ້ມ */
}

/* 4.2. ປ້າຍຂາວ ຕົວອັກສອນຟ້າອ່ອນ (ກມ) - ບໍລິສັດຮ່ວມທຸນ/ອົງການສະຫະປະຊາຊາດ */
.plate-badge.plate-white-lightblue {
    background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
    border-color: #60a5fa;
}
.plate-badge.plate-white-lightblue .plate-province,
.plate-badge.plate-white-lightblue .plate-number {
    color: #60a5fa; /* ຟ້າອ່ອນ */
}

/* 5. ປ້າຍແດງ ຕົວຂາວ ມີຂີດລາງ (ປກສ) - ປ້ອງກັນຄວາມສະຫງົບ/ຕຳຫຼວດ */
.plate-badge.plate-red-underline {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    border-color: #7f1d1d;
}
.plate-badge.plate-red-underline .plate-province,
.plate-badge.plate-red-underline .plate-number {
    color: #fff;
}

/* 6. ປ້າຍແດງ - ປ້ອງກັນຄວາມສະຫງົບ/ກອງທັບ */
.plate-badge.plate-red {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    border-color: #7f1d1d;
}
.plate-badge.plate-red .plate-province,
.plate-badge.plate-red .plate-number {
    color: #fff;
}

/* 7. ປ້າຍແດງ - ຊົ່ວຄາວ/ສົ່ງອອກ */
.plate-badge.plate-red-temp {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    border-color: #7f1d1d;
    border-style: dashed; /* ເສັ້ນປະ */
}
.plate-badge.plate-red-temp .plate-province,
.plate-badge.plate-red-temp .plate-number {
    color: #fff;
}

/* 8. ປ້າຍຂາວ ຂອບຟ້າ - 2 ຖ (ລົດຂອງລັດຖະບານ) */
.plate-badge.plate-white-blue {
    background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
    border: 3px solid #2563eb;
    border-radius: 8px;
}
.plate-badge.plate-white-blue .plate-province,
.plate-badge.plate-white-blue .plate-number {
    color: #000;
}

/* 9. ປ້າຍຟ້າ - ສ່ວນຕົວ 1% (ພື້ນຫຼັງຟ້າ ຕົວອັກສອນຂາວ) */
.plate-badge.plate-white-1percent {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border-color: #2563eb;
}
.plate-badge.plate-white-1percent .plate-province,
.plate-badge.plate-white-1percent .plate-number {
    color: #fff;
}

/* 10. ປ້າຍຂາວ/ຟ້າ - ສບທ (ASEAN/International) */
.plate-badge.plate-asean {
    background: linear-gradient(to right, #ffffff 50%, #2563eb 50%);
    border-color: #333;
}
.plate-badge.plate-asean .plate-province {
    color: #000;
    background: #fff;
    padding: 2px 4px;
    border-radius: 4px;
    margin-bottom: 2px;
}
.plate-badge.plate-asean .plate-number {
    color: #fff;
}

/* 11. ປ້າຍຂາວ ຕົວອັກສອນຟ້າ - ສປ (Diplomatic) */
.plate-badge.plate-diplomat {
    background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
    border-color: #2563eb;
    border: 2px solid #2563eb;
}
.plate-badge.plate-diplomat .plate-province,
.plate-badge.plate-diplomat .plate-number {
    color: #2563eb;
}

/* Common text styles */
.plate-province {
    font-size: 9px;
    font-weight: bold;
    display: block;
    line-height: 1;
    text-transform: uppercase;
}
.plate-number {
    font-size: 15px;
    font-weight: 900;
    display: block;
    line-height: 1.2;
    letter-spacing: 1px;
}
.status-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.status-active { background: #dcfce7; color: #16a34a; }
.status-warning { background: #fef9c3; color: #ca8a04; }
.status-expired { background: #fee2e2; color: #dc2626; }
.data-table th {
    background: #f8fafc;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 15px;
}
.data-table td {
    padding: 12px 15px;
    vertical-align: middle;
    font-size: 14px;
}
.info-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    border-left: 4px solid #27bc9c;
}
.expiry-warning {
    color: #ca8a04;
    font-weight: 600;
}
.expiry-danger {
    color: #dc2626;
    font-weight: 600;
}
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-database me-2"></i>ຂໍ້ມູນພາຫະນະ</h4>
                        <p class="text-muted small mb-0">ຈັດການຂໍ້ມູນລະອຽດຂອງພາຫະນະທັງໝົດ</p>
                    </div>
                    <div class="d-flex gap-2">
                        
                        <a href="#" class="btn text-white" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); border: none; border-radius: 8px;">
                            <i class="fas fa-download me-2"></i>ດາວໂຫລດຂໍ້ມູນ
                        </a>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="info-card" style="border-left-color: #27bc9c;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small mb-1">ພາຫະນະທັງໝົດ</p>
                                    <h5 class="fw-bold mb-0"><?= $total_vehicles ?></h5>
                                </div>
                                <div class="rounded-circle p-2" style="background: #e6f7f3;">
                                    <i class="fas fa-car fa-lg" style="color: #27bc9c;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-card" style="border-left-color: #16a34a;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small mb-1">ສະຖານະປົກກະຕິ</p>
                                    <h5 class="fw-bold mb-0 text-success"><?= $active_count ?></h5>
                                </div>
                                <div class="rounded-circle p-2" style="background: #f0fdf4;">
                                    <i class="fas fa-check-circle fa-lg text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-card" style="border-left-color: #f59e0b;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small mb-1">ໃກ້ຫມົດອາຍຸ</p>
                                    <h5 class="fw-bold mb-0" style="color: #f59e0b;"><?= $warning_count ?></h5>
                                </div>
                                <div class="rounded-circle p-2" style="background: #fef3c7;">
                                    <i class="fas fa-exclamation-triangle fa-lg" style="color: #f59e0b;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-card" style="border-left-color: #2563eb;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small mb-1">ກວດສອບປີນີ້</p>
                                    <h5 class="fw-bold mb-0 text-primary">3</h5>
                                </div>
                                <div class="rounded-circle p-2" style="background: #dbeafe;">
                                    <i class="fas fa-clipboard-check fa-lg text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="small text-muted mb-1">ຄົ້ນຫາ</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຊື່ເຈົ້າຂອງ, ທະບຽນ, ຍີ່ຫໍ້..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-muted mb-1">ປະເພດ</label>
                                <select name="type" class="form-select bg-light border-0">
                                    <option value="">ທັງໝົດ</option>
                                    <option value="ລົດຈັກ" <?= $filter_type === 'ລົດຈັກ' ? 'selected' : '' ?>>ລົດຈັກ</option>
                                    <option value="SUV" <?= $filter_type === 'SUV' ? 'selected' : '' ?>>SUV</option>
                                    <option value="ລົດກະບະ" <?= $filter_type === 'ລົດກະບະ' ? 'selected' : '' ?>>ລົດກະບະ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-muted mb-1">ສະຖານະ</label>
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="">ທັງໝົດ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ປົກກະຕິ</option>
                                    <option value="warning" <?= $filter_status === 'warning' ? 'selected' : '' ?>>ໃກ້ຫມົດອາຍຸ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-muted mb-1">ປີລົດ</label>
                                <select name="year" class="form-select bg-light border-0">
                                    <option value="">ທັງໝົດ</option>
                                    <option value="2023" <?= $filter_year === '2023' ? 'selected' : '' ?>>2023</option>
                                    <option value="2022" <?= $filter_year === '2022' ? 'selected' : '' ?>>2022</option>
                                    <option value="2021" <?= $filter_year === '2021' ? 'selected' : '' ?>>2021</option>
                                    <option value="2020" <?= $filter_year === '2020' ? 'selected' : '' ?>>2020</option>
                                    <option value="2019" <?= $filter_year === '2019' ? 'selected' : '' ?>>2019</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">
                                    <i class="fas fa-filter me-2"></i>ກອງຂໍ້ມູນ
                                </button>
                                <?php if ($search || $filter_type || $filter_status || $filter_year): ?>
                                <a href="vehicle_data.php" class="btn btn-light w-100 border mt-2" style="border-radius: 8px;">ລ້າງຟິວເຕີ</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table data-table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ທະບຽນລົດ</th>
                                        <th>ຂໍ້ມູນເຈົ້າຂອງ</th>
                                        <th>ຂໍ້ມູນລົດ</th>
                                        <th>ເລກຈັກ / ເລກຖັງ</th>
                                        <th>ວັນທີ່ລົງທະບຽນ</th>
                                        <th>ຄ່າທຳນຽມ</th>
                                        <th>ກວດສອບຕໍ່ໄປ</th>
                                        <th>ສະຖານະ</th>
                                        <th class="text-center">ຈັດການ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($filtered as $v):
                                        $tax_days = daysUntil($v['tax_expiry']);
                                        $inspection_days = daysUntil($v['next_inspection']);
                                        
                                        $tax_class = $tax_days > 90 ? '' : ($tax_days > 30 ? 'expiry-warning' : 'expiry-danger');
                                        $insp_class = $inspection_days > 90 ? '' : ($inspection_days > 30 ? 'expiry-warning' : 'expiry-danger');
                                        
                                        $status_info = [
                                            'active' => ['class' => 'status-active', 'label' => 'ປົກກະຕິ'],
                                            'warning' => ['class' => 'status-warning', 'label' => 'ໃກ້ຫມົດອາຍຸ'],
                                            'expired' => ['class' => 'status-expired', 'label' => 'ຫມົດອາຍຸ']
                                        ];
                                        $s = isset($status_info[$v['status']]) ? $status_info[$v['status']] : $status_info['active'];
                                    ?>
                                    <tr>
                                        <td>
                                            <?php 
                                            $plateColorClass = GetPlateColorClass($v['plate_type']);
                                            $provinceDisplay = DisplayProvince($v['plate_type'], $v['province']);
                                            ?>
                                            <div class="plate-badge <?= $plateColorClass ?>">
                                                <?php if (!empty($provinceDisplay)): ?>
                                                <span class="plate-province"><?= $provinceDisplay ?></span>
                                                <?php endif; ?>
                                                <span class="plate-number">
                                                    <span class="plate-type"><?= $v['plate_type'] ?></span> <span class="plate-no"><?= $v['plate_no'] ?></span>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($v['owner_name']) ?></strong><br>
                                            <small class="text-muted"><i class="fas fa-phone me-1"></i><?= $v['owner_phone'] ?></small>
                                        </td>
                                        <td>
                                            <strong><?= $v['brand'] ?> <?= $v['model'] ?></strong><br>
                                            <small class="text-muted"><?= $v['year'] ?> | <?= $v['color'] ?> | <?= $v['type'] ?></small>
                                        </td>
                                        <td>
                                            <small><i class="fas fa-cog me-1 text-muted"></i><?= $v['engine_no'] ?></small><br>
                                            <small><i class="fas fa-barcode me-1 text-muted"></i><?= $v['chassis_no'] ?></small>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($v['reg_date'])) ?></td>
                                        <td>
                                            <small>ຫມົດ: <?= date('d/m/Y', strtotime($v['tax_expiry'])) ?></small><br>
                                            <small class="<?= $tax_class ?>"><i class="fas fa-clock me-1"></i>ອີກ <?= $tax_days ?> ວັນ</small>
                                        </td>
                                        <td>
                                            <small><?= date('d/m/Y', strtotime($v['next_inspection'])) ?></small><br>
                                            <small class="<?= $insp_class ?>"><i class="fas fa-clock me-1"></i>ອີກ <?= $inspection_days ?> ວັນ</small>
                                        </td>
                                        <td>
                                            <span class="status-badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="vehicle_view.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-primary" title="ເບິ່ງ">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="vehicle_edit.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-success" title="ແກ້ໄຂ">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger" title="ລົບ">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * JavaScript: ຟັງຊັນການສະແດງຊື່ແຂວງ (10 ປະເພດ)
 * ບາງປະເພດບໍ່ສະແດງຊື່ແຂວງ
 */
function DisplayProvince(plateType, provinceName) {
    // ປ້າຍທີ່ບໍ່ຕ້ອງສະແດງຊື່ແຂວງ (ລັດຖະບານ, ທີ່ການ, ຕຳຫຼວດ, ກອງທັບ, ສາກົນ)
    const noProvincePlates = ['ປກສ', 'ກທ', 'ຂຕ', 'ສປຊ', 'ສປ', 'ສທ'];
    
    if (noProvincePlates.includes(plateType)) {
        return "";
    }
    
    // ຖ້າເປັນປ້າຍອື່ນ ໃຫ້ສະແດງຊື່ແຂວງ
    return provinceName;
}

/**
 * JavaScript: ຟັງຊັນກໍານົດສີປ້າຍທະບຽນຕາມປະເພດ (10 ປະເພດ)
 * ກັບຄືນຊັ້ນ CSS ທີ່ເໝາະສົມ
 */
function GetPlateColorClass(plateType) {
    switch (plateType) {
        // 1. ປ້າຍເຫຼືອງ (ຂໍ, ກນ) - ປ້າຍທົ່ວໄປ/ສ່ວນຕົວ
        case 'ຂ':
        case 'ຂ1ົ':
        case 'ຂ2':
        case 'ຂ3':
        case 'ຂ4':
        case 'ກນ':  // ປ້າຍເຫຼືອງ ຕົວດຳ - ສ່ວນບຸກຄົນ
            return 'plate-yellow';
        
        // 2. ປ້າຍເຫຼືອງ (ກຄ) - ລົດໂດຍສານສາທາລະນະ (ຕົວອັກສອນສີຂຽວ)
        case 'ກຄ':
        case 'ກຍ':
        case 'ກດ':
        case 'ກບ':
        case 'ກປ':
        case 'ດຂ':
        case 'ດຄ':
        case 'ດຍ':
        case 'ດດ':
        case 'ດທ':
            return 'plate-yellow-green';
        
        // 3. ປ້າຍຟ້າ - ລັດຖະບານ/ບໍລິຫານລັດ (ພື້ນຫຼັງຟ້າ ຕົວອັກສອນຂາວ)
        case 'ກຊ':
            return 'plate-blue';
        
      
        
        // 4. ປ້າຍຂາວ - ບໍລິສັດ 100%
        case 'ບຈ':
        case 'ບສ':  // ປ້າຍຂາວ ຕົວດຳ - ລົດບໍລິສັດ/ທຸລະກິດ
            return 'plate-white';
        
        // 2.1. ປ້າຍເຫຼືອງ ຕົວອັກສອນຟ້າອ່ອນ (ກກ) - ລົດສ່ວນບຸກຄົນຕ່າງດ້າວ
        case 'ກກ':
            return 'plate-yellow-blue';
        
        // 4.1. ປ້າຍຂາວ ຕົວອັກສອນນ້ຳເງິນເຂັ້ມ (ຂຕ) - ອົງການລະຫວ່າງປະເທດ
        case 'ຂຕ':
            return 'plate-white-darkblue';
        
        // 4.2. ປ້າຍຂາວ ຕົວອັກສອນຟ້າອ່ອນ (ກມ) - ບໍລິສັດຮ່ວມທຸນ/ອົງການສະຫະປະຊາຊາດ
        case 'ກມ':
            return 'plate-white-lightblue';
        
        // 4. ປ້າຍແດງ ຕົວຂາວ ມີຂີດລາງ (ປກສ) - ປ້ອງກັນຄວາມສະຫງົບ/ຕຳຫຼວດ
        case 'ປກສ':
            return 'plate-red-underline';
        
        // 5. ປ້າຍແດງ - ປ້ອງກັນຄວາມສະຫງົບ/ກອງທັບ
        case 'ປກ':
        case 'ປຕ':
        case 'ກສ':
        case 'ກທ':  // ປ້າຍແດງ - ກອງທັບ
            return 'plate-red';
        
        // 6. ປ້າຍແດງ - ຊົ່ວຄາວ/ສົ່ງອອກ
        case 'ປທສ':
        case 'ສສ':
            return 'plate-red-temp';
        
        // 7. ປ້າຍຂາວ ຂອບຟ້າ - 2 ຖ
        case '2ຖ':
        case 'ຖ2':
            return 'plate-white-blue';
        
        // 8. ປ້າຍຂາວ - ສ່ວນຕົວ 1%
        case 'ສ1':
        case '1ສ':
            return 'plate-white-1percent';
        
        // 9. ປ້າຍຂາວ/ຟ້າ - ສບທ (ASEAN)
        case 'ສບທ':
        case 'ສກ':
            return 'plate-asean';
        
        // 10. ປ້າຍຟ້າ/ຂາວ - ສປຊ (Diplomatic)
        case 'ສທ':
        case 'ສປຊ':
            return 'plate-diplomat';
        
        // Default: ປ້າຍເຫຼືອງ
        default:
            return 'plate-yellow';
    }
}

// Example usage:
// const plateType = "ຂຕ";
// const province = "ສະຫວັນນະເຂດ";
// console.log(DisplayProvince(plateType, province)); // Output: "" (empty)
</script>

<?php include '../includes/footer.php'; ?>
