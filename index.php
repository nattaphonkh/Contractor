<?php
    session_start();
    session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Thai Language -->
        <meta charset="UTF-8">

        <!-- Bootstrap -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Icon Bootstrap -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <title>Document</title>
</head>
<style>
    .btn-success {
        font-size: 25px; /* กำหนดขนาดเริ่มต้น */
        transition: transform 0.5s ease; /* เพิ่ม transition เพื่อให้การเปลี่ยนขนาดนุ่มนวล */
         transform-origin: right center;
        display: inline-block; /* สำคัญ: ต้องกำหนดให้เป็น inline-block หรือ block เพื่อให้ transform ทำงานได้ดี */
    }
    .btn-info {
        font-size: 25px; /* กำหนดขนาดเริ่มต้น */
        transition: transform 0.5s ease; /* เพิ่ม transition เพื่อให้การเปลี่ยนขนาดนุ่มนวล */
         transform-origin: left center;
        display: inline-block; /* สำคัญ: ต้องกำหนดให้เป็น inline-block หรือ block เพื่อให้ transform ทำงานได้ดี */
    }
    .btn:hover {
        transform: scale(1.2);
    }
    body {
        background-color: whitesmoke;
        padding: 300px;
    }
    .row {
        background-color: white; 
        max-height: 100%; 
        border-radius: 20px;
    }
    .row .col-6 {
        padding: 50px 0 50px 0;
        text-align: center;
    }
    .btn{
        font-size: 40px;
    }

</style>
<body>
    <div class="container">
        <div class="row">
            <div class="col-6">
                <button type="button" class="btn btn-success btn-lg" onclick="window.location.href='send_contractored.php'">แบบฟอร์มส่งงานรับเหมา</button>
            </div>
            <div class="col-6">
                <button type="button" class="btn btn-info btn-lg" onclick="window.location.href='receive_contractored.php'">แบบฟอร์มรับงานรับเหมา</button>
            </div>
        </div>
    </div>
</body>
</html>