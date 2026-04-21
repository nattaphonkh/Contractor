<?php
session_start();
ob_start();
// กำหนด Header ให้บราวเซอร์ทราบว่าข้อมูลที่ส่งกลับไปคือ JSON
header('Content-Type: application/json; charset=utf-8');

$servername = "localhost";
$username = "root";
$password = ""; // ใส่รหัสผ่านถ้ามี
$dbname = "Contractor";

// 1. สร้างการเชื่อมต่อแบบ Procedural
$conn = mysqli_connect($servername, $username, $password, $dbname);

// ตั้งค่าให้รองรับภาษาไทย
mysqli_set_charset($conn, "utf8");

// 2. ตรวจสอบการเชื่อมต่อ
if (!$conn) {
    // หากเชื่อมต่อไม่ได้ ให้ส่ง JSON error กลับไป
    die(json_encode(array("error" => "Connection failed: " . mysqli_connect_error())));
}

// 3. เตรียมคำสั่ง SQL (SELECT *)
$sql = "SELECT * FROM data_send WHERE Contractor_No = '". $_SESSION['Contractor_No'] ."'";
$result = mysqli_query($conn, $sql); // ใช้ mysqli_query()

$data = array();

// 4. ตรวจสอบและวนลูปดึงข้อมูล
if (mysqli_num_rows($result) > 0) {
    // ใช้ while loop และ mysqli_fetch_assoc()
    while($row = mysqli_fetch_assoc($result)) {
        // เก็บข้อมูลแต่ละแถวใน array
        $data[] = $row;
    }
}

// 5. ปิดการเชื่อมต่อ
mysqli_close($conn);

// 6. แปลง array ทั้งหมดให้เป็น JSON string แล้วส่งกลับไปให้ JavaScript
echo json_encode($data);
?>
