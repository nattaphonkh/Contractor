<?php
// กำหนด Content-Type เป็น plain/text เพื่อความง่ายในการอ่าน
header('Content-Type: text/plain');

// ดึงเวลาปัจจุบันจากเซิร์ฟเวอร์
$current_time = date('H:i:s'); // รูปแบบ ชั่วโมง:นาที:วินาที

// ส่งค่าเวลานั้นกลับไปเป็นข้อความธรรมดา
echo $current_time;
?>
