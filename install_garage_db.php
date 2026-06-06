<?php
require_once 'config/db.php';

echo "<h3>ກຳລັງຕິດຕັ້ງຖານຂໍ້ມູນ ສູນສ້ອມແປງ...</h3>";

try {
    $sql = file_get_contents('database/garage_centers.sql');
    $conn->exec($sql);
    echo "<p style='color: green;'>ຕິດຕັ້ງ Table `garage_centers` ສຳເລັດແລ້ວ!</p>";
    echo "<a href='modules/garage_centers.php'>ກັບຄືນສູ່ໜ້າຈັດການສູນສ້ອມແປງ</a>";
} catch(PDOException $e) {
    echo "<p style='color: red;'>ເກີດຂໍ້ຜິດພາດ: " . $e->getMessage() . "</p>";
}
?>
