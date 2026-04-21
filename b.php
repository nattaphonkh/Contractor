<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการสินค้า MySQLi Procedural AJAX</title>
    <!-- ตรวจสอบให้แน่ใจว่า jQuery โหลดสำเร็จแล้ว -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

    <h1>รายการสินค้า (Procedural Style)</h1>

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>ชื่อสินค้า</th>
                <th>ราคา</th>
                <th>สถานะ</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody id="product_table_body">
            <!-- ข้อมูลจะโหลดเข้ามาที่นี่ -->
        </tbody>
    </table>

    <script>
    $(document).ready(function() {

        function refreshProductTable() {
            // เรียกใช้ไฟล์ PHP Procedural ที่สร้างไว้
            $.ajax({
                url: 'a.php',
                type: 'GET',
                dataType: 'json',
                success: function(products) {
                    let tableHtml = '';
                    // วนลูปข้อมูลที่ได้กลับมา
                    $.each(products, function(index, data_send) {
                        tableHtml += '<tr>';
                        tableHtml += '<td>' + data_send.Barcode_ID + '</td>';
                        tableHtml += '<td>' + data_send.Tied + '</td>';
                        tableHtml += '<td>' + data_send.Date + '</td>';
                        tableHtml += '<td>' + data_send.Time + '</td>';
                        tableHtml += '<td>' + data_send.Status + '</td>';
                        tableHtml += '</tr>';
                    });
                    $('#product_table_body').html(tableHtml);
                },
                error: function(xhr, status, error) {
                    console.error("Error: " + error);
                    $('#product_table_body').html('<tr><td colspan="4">ไม่สามารถดึงข้อมูลได้</td></tr>');
                }
            });
        }

        // โหลดข้อมูลครั้งแรกและตั้งเวลาทุก 5 วินาที
        refreshProductTable();
        setInterval(refreshProductTable, 5000);
    });
    </script>

</body>
</html>
