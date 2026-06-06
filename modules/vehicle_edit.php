<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// 1. ดึงข้อมูลรถจาก Database ตาม ID ที่ส่งมา
// สมมติข้อมูลสำหรับการแสดงผล (ในระบบจริงต้องใช้ SELECT * FROM vehicles WHERE id = $id)
$v = [
    'id' => 1,
    'brand' => 'HONDA',
    'model' => 'Click',
    'color' => 'ດຳ',
    'cc' => '125',
    'plate_no' => 'ກນ 1234',
    'plate_type' => 'ປ້າຍລົດເອກະຊົນ',
    'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
    'engine_no' => '123456',
    'chassis_no' => '123456',
    'year' => '2021',
    'use_type' => 'ນຳໃຊ້ສ່ວນຕົວ',
    'owner' => 'ທ້າວ ວັດທະຈັກ ເອກະລາດ',
    'status' => 'confirm', // ค่าที่ส่งมาจาก DB: waiting, check, confirm, error, expired
];
?>

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .main-content { background: #fff; border-radius: 15px; padding: 30px; margin-top: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
    .form-label { font-size: 0.85rem; font-weight: 600; color: #555; margin-bottom: 5px; }
    .form-label span { color: #dc3545; }
    .form-control-sm, .form-select-sm { border-radius: 8px; padding: 0.5rem; border: 1px solid #dee2e6; }
    
    /* สไตล์ปุ่มสถานะตาม Screenshot (3) */
    .status-group .btn {
        font-size: 0.8rem;
        padding: 6px 15px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        background: #fff;
        color: #666;
        transition: all 0.2s;
    }
    .btn-check:checked + .btn-waiting { border-color: #ddd; color: #999; }
    .btn-check:checked + .btn-check-status { border-color: #ffc107; color: #ffc107; background: #fffbeb; }
    .btn-check:checked + .btn-confirm { background: #198754; color: #fff; border-color: #198754; }
    .btn-check:checked + .btn-error { border-color: #dc3545; color: #dc3545; background: #fff5f5; }
    .btn-check:checked + .btn-expired { border-color: #0dcaf0; color: #0dcaf0; background: #f0faff; }

    .section-title { font-size: 1rem; font-weight: 700; margin-bottom: 20px; color: #333; }
    .btn-save { background-color: #198754; color: white; border-radius: 10px; padding: 8px 20px; border: none; }
    .btn-back { background-color: #fff; color: #666; border-radius: 10px; padding: 8px 20px; border: 1px solid #dee2e6; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0"><?php include '../includes/sidebar.php'; ?></div>

        <div class="col-lg-10 p-4">
            <form action="process_update_vehicle.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $v['id'] ?>">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold m-0">ແກ້ໄຂພາຫະນະ</h4>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-save shadow-sm"><i class="fas fa-save me-2"></i> ບັນທຶກ</button>
                        <a href="vehicle.php" class="btn-back shadow-sm"><i class="fas fa-times me-2"></i> ກັບຄືນ</a>
                    </div>
                </div>

                <div class="main-content">
                    <p class="section-title">ພາຫະນະ</p>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">ຮູບ</label>
                            <input type="file" name="vehicle_img" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">ຍີ່ຫໍ້ພາຫະນະ<span>*</span></label>
                            <select name="brand" class="form-select form-select-sm">
                                <option value="HONDA" <?= $v['brand'] == 'HONDA' ? 'selected' : '' ?>>HONDA</option>
                                <option value="TOYOTA" <?= $v['brand'] == 'TOYOTA' ? 'selected' : '' ?>>TOYOTA</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ລຸ້ນ<span>*</span></label>
                            <input type="text" name="model" class="form-control form-control-sm" value="<?= $v['model'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ສີ<span>*</span></label>
                            <input type="text" name="color" class="form-control form-control-sm" value="<?= $v['color'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ຊີຊີ</label>
                            <input type="text" name="cc" class="form-control form-control-sm" value="<?= $v['cc'] ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ເລກທະບຽນລົດ<span>*</span></label>
                            <input type="text" name="plate_no" class="form-control form-control-sm" value="<?= $v['plate_no'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ສີປ້າຍທະບຽນລົດ<span>*</span></label>
                            <input type="text" name="plate_type" class="form-control form-control-sm" value="<?= $v['plate_type'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ແຂວງ<span>*</span></label>
                            <input type="text" name="province" class="form-control form-control-sm" value="<?= $v['province'] ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ເລກຈັກ<span>*</span></label>
                            <input type="text" name="engine_no" class="form-control form-control-sm" value="<?= $v['engine_no'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ເລກຖັງ<span>*</span></label>
                            <input type="text" name="chassis_no" class="form-control form-control-sm" value="<?= $v['chassis_no'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ປີຜະລິດ<span>*</span></label>
                            <input type="text" name="year" class="form-control form-control-sm" value="<?= $v['year'] ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ປະເພດການນຳໃຊ້</label>
                            <input type="text" name="use_type" class="form-control form-control-sm" value="<?= $v['use_type'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ຜູ້ໃຊ້ຫຼັກ<span>*</span></label>
                            <select name="owner" class="form-select form-select-sm">
                                <option value="<?= $v['owner'] ?>"><?= $v['owner'] ?></option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ຜູ້ໃຊ້ຮອງ</label>
                            <input type="text" name="sub_owner" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ຮູບທະບຽນລົດ</label>
                            <input type="file" name="plate_img" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ປຶ້ມຕິດຕາມ (ດ້ານໜ້າ)</label>
                            <input type="file" name="book_front" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ປຶ້ມຕິດຕາມ (ດ້ານຫຼັງ)</label>
                            <input type="file" name="book_back" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ໝົດອາຍຸວັນທີ</label>
                            <input type="date" name="exp_date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">ສະຖານະ<span>*</span></label>
                            <div class="status-group d-flex gap-2 flex-wrap">
                                <input type="radio" class="btn-check" name="status" id="s1" value="waiting" <?= $v['status']=='waiting'?'checked':'' ?>>
                                <label class="btn btn-waiting" for="s1">ລໍຖ້າ</label>

                                <input type="radio" class="btn-check" name="status" id="s2" value="check" <?= $v['status']=='check'?'checked':'' ?>>
                                <label class="btn btn-check-status" for="s2">ກວດສອບ</label>

                                <input type="radio" class="btn-check" name="status" id="s3" value="confirm" <?= $v['status']=='confirm'?'checked':'' ?>>
                                <label class="btn btn-confirm" for="s3">ຢືນຢັນ</label>

                                <input type="radio" class="btn-check" name="status" id="s4" value="error" <?= $v['status']=='error'?'checked':'' ?>>
                                <label class="btn btn-error" for="s4">ຜິດພາດ</label>

                                <input type="radio" class="btn-check" name="status" id="s5" value="expired" <?= $v['status']=='expired'?'checked':'' ?>>
                                <label class="btn btn-expired" for="s5">ໝົດອາຍຸ</label>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>