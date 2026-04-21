<?php
    session_start();
    ob_start();
    include_once("Connections/Connection.php");
    date_default_timezone_set("Asia/Bangkok"); 
    $Count = 1;
    $sql_check_date = "SELECT * FROM receive_contractored";
    $result_check_date = mysqli_query($conn, $sql_check_date);
    if (mysqli_num_rows($result_check_date) > 0) {
        while($row = mysqli_fetch_assoc($result_check_date)) {
            if(date("d/m/Y") ==  $row["Contractor_Date"] && $row["Contractor_No"] == TRUE){
                $Count = $Count + 1;
            }else{
                $Count = 1;   
            }   
        }
    }
    $Total_Count = 0;
    $Count_tied = 1;
    
    if(empty($_SESSION["Contractor_No"]) == TRUE){
        $Contractor_No = '';
    }else{
        $sql_tied = "SELECT * FROM data_received WHERE Contractor_No = '". $_SESSION["Contractor_No"] ."'";
        $result_tied = mysqli_query($conn, $sql_tied);
        if (mysqli_num_rows($result_tied) > 0) {
            while($row_tied = mysqli_fetch_assoc($result_tied)) {
                if($row_tied['Contractor_No'] == $_SESSION["Contractor_No"] ){
                    $Count_tied = $row_tied["Tied"] + 1;
                }else{
                    $Count_tied = 1;   
                }   
            }
        }
        $sql_count = "SELECT * FROM data_received WHERE Contractor_No = '". $_SESSION["Contractor_No"] ."'";
        $result_count = mysqli_query($conn, $sql_count);
        $row_count = mysqli_fetch_assoc($result_count);
        if(!empty($row_count)){
            $Num_Q = $row_count["Quantity"];
            if ($result_count) {
                $Total_Count = mysqli_num_rows($result_count) * $Num_Q; // นับแถวจากผลลัพธ์
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($con);
                
            }
        }
    }
    $Quantity_select = '';
    if(empty($_SESSION["Contractor_No"]) == TRUE){
        $Contractor_No_IN = '';
        $Contractor_Date_select = '';
        $Contractor_Emp_select = '';
        $Quantity_select = '';
    }else{
        $Contractor_No_IN = $_SESSION["Contractor_No"];
        $sql_select_data_contrac = "SELECT * FROM receive_contractored WHERE Contractor_No = '". $_SESSION["Contractor_No"] ."'";
        $result_select_data_contrac = mysqli_query($conn, $sql_select_data_contrac);
        if (mysqli_num_rows($result_select_data_contrac) > 0) {
            while($row_select_data_contrac = mysqli_fetch_assoc($result_select_data_contrac)) {
                $Contractor_Date_select =  $row_select_data_contrac["Contractor_Date"];
                $Contractor_Emp_select =  $row_select_data_contrac["Contractor_Emp"];
            }
        }
        $sql_select_data_contrac_im = "SELECT * FROM data_received WHERE Contractor_No = '". $_SESSION["Contractor_No"] ."'";
        $result_select_data_contrac_im = mysqli_query($conn, $sql_select_data_contrac_im);
        if (mysqli_num_rows($result_select_data_contrac_im) > 0) {
            while($row_select_data_contrac_im = mysqli_fetch_assoc($result_select_data_contrac_im)) {
                $Quantity_select = $row_select_data_contrac_im["Quantity"];
            }
        }
    }

    if(isset($_POST["select"])){
        $Contractor_No_select = $_POST["Contractor_No"];
        $_SESSION["Contractor_No"] = "$Contractor_No_select";
        header("Refresh:0");
    }

    if(isset($_POST["Delete"])){
        $sql_delete = "DELETE FROM data_received WHERE Contractor_No = '". trim($_POST["Contractor_No"]) ."' AND Barcode_ID = '". trim($_POST["Barcode_ID"]) ."'";
        if (mysqli_query($conn, $sql_delete)) {
            header("Refresh:0");
        } else {
        
        }
    }
    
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

        <!-- SweetAlert -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <!-- Excel Export -->
        <script src="//ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
        <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
    </head>
    <title>ฟอร์มรับงานรับเหมา</title>
    <style>
        .arrows {
            font-size: 25px; /* กำหนดขนาดเริ่มต้น */
            transition: transform 0.5s ease; /* เพิ่ม transition เพื่อให้การเปลี่ยนขนาดนุ่มนวล */
            display: inline-block; /* สำคัญ: ต้องกำหนดให้เป็น inline-block หรือ block เพื่อให้ transform ทำงานได้ดี */
        }
        .arrows:hover {
            transform: scale(1.2);
            color: red; /* ขยายขนาดเป็น 1.2 เท่าเมื่อชี้เมาส์ */
        }
        .btn-success, .btn-danger{
            /* กำหนดขนาดเริ่มต้น */
            transition: transform 0.5s ease; /* เพิ่ม transition เพื่อให้การเปลี่ยนขนาดนุ่มนวล */
            display: inline-block; /* สำคัญ: ต้องกำหนดให้เป็น inline-block หรือ block เพื่อให้ transform ทำงานได้ดี */
        }
        .btn-success:hover, .btn-danger:hover{
            transform: scale(1.1);
        }
        .excel-bt, .refresh {
            /* กำหนดขนาดเริ่มต้น */
            transition: transform 0.5s ease; /* เพิ่ม transition เพื่อให้การเปลี่ยนขนาดนุ่มนวล */
            display: inline-block; /* สำคัญ: ต้องกำหนดให้เป็น inline-block หรือ block เพื่อให้ transform ทำงานได้ดี */
        }
        .excel-bt:hover, .refresh:hover {
            transform: scale(1.1);
            cursor: pointer;
        }
        .table-responsive {
            height: 350px; /* กำหนดความสูงที่ต้องการ */
            overflow-y: scroll; /* ทำให้เกิดแถบเลื่อนแนวตั้ง */
            overflow-x: scroll; /* ทำให้เกิดแถบเลื่อนแนวนอน */
            border: 1px solid #ccc; /* เพิ่มเส้นขอบให้เห็นชัดเจน */
        }
        .table-responsive-modal {
            height: 700px; /* กำหนดความสูงที่ต้องการ */
            overflow-y: scroll; /* ทำให้เกิดแถบเลื่อนแนวตั้ง */
            overflow-x: scroll; /* ทำให้เกิดแถบเลื่อนแนวนอน */
            border: 1px solid #ccc; /* เพิ่มเส้นขอบให้เห็นชัดเจน */
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            /* ทำให้หัวตารางติดหนึบ */
            position: sticky;
            top: 0; /* ล็อคไว้ที่ด้านบนสุด */
            background-color: #f2f2f2; /* กำหนดสีพื้นหลังเพื่อป้องกันเนื้อหาทะลุ */
            z-index: 1; /* ตรวจสอบให้แน่ใจว่าหัวตารางอยู่ด้านบนเนื้อหา */
        }
        .limited-td {
            max-width: 100px;
            width: 20%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        input[type=text].UpperNotBar {
            text-transform: uppercase;
        }
        input[type=text].Upper {
            font-weight: bolder;
            text-transform: uppercase;
        }
        input[type=text].Upper:focus {
            background-color: lightgreen; 
            color: blue;
            font-weight: bolder;
            text-transform: uppercase;
        }
        
        .tooltip {
        --bs-tooltip-bg: #000000ff; /* Red background */
        --bs-tooltip-color: #ffffffff; /* White text */
        --bs-tooltip-font-size: bold:
        }

    </style>
    <body style="background-color: whitesmoke; padding-top: 20px">
        <div class="container" id="content_area">
            <div class="row container px-5 pt-lg-5  pb-lg-5" style="background-color: white; max-height: 100%; border-radius: 20px;">
                <div class="row">
                    <div class="col-6">
                        <h4 style="padding-bottom: 20px;"><strong><i class="bi bi-arrow-left-square-fill arrows" onclick="window.location.href='index.php'"></i> ข้อมูลรายละเอียด-รับงานเหมา</strong></h4>
                    </div>
                    <div class="col-6" style="text-align: right; font-size: 30px;">
                        <i class="bi bi-arrow-clockwise refresh" onclick="window.location.href='receive_contractored.php'"></i>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-4">
                            <p class="form-label mb-3" style="text-align: right;">เลขที่ใบรับงานรับเหมา :</p>
                            <p class="form-label mb-3" style="text-align: right;">วันที่รับงาน :</p>
                            <p class="form-label mb-3" style="text-align: right;">รับงานเหมาโดย :</p>        
                        </div>
                        <div class="col-8">
                            <div>
                                
                                <?php
                                    if(isset($_POST["PLUS"])){
                                        session_unset();
                                        $Contractor_No_IN = "C3RSL-" . date("ymd") . sprintf("%04d", $Count);
                                        $Contractor_Date_select = date("d/m/Y");
                                        $Contractor_Emp_select = "";
                                        $Quantity_select = "";
                                        $Total_Count = 0;
                                    }
                                ?>
                                    <div class="input-group mb-2">               
                                        <input type="text" class="form-control form-control-sm" id="Contractor_No" name="Contractor_No" value="<?php echo $Contractor_No_IN; ?>" autocomplete="off">
                                        <button type="button" class="btn btn-primary btn-sm" style="margin-right:5px; font-weight: bold;" data-bs-toggle="modal" data-bs-target="#Contractor" ><i class="bi bi-three-dots"></i></button><br>
                                        <form method="POST">
                                            <button type="submit" class="btn btn-primary btn-sm" style="font-weight: bold;" name="PLUS"><i class="bi bi-plus-lg"></i></button>
                                        </form>
                                    </div>
                                    <input type="text" class="form-control form-control-sm mb-2" id="Date" name="Date" value="<?php echo $Contractor_Date_select; ?>" style="text-align: center;" autocomplete="off" readonly>
                                    <input type="text" class="form-control form-control-sm mb-2" id="Contractor_Emp" name="Contractor_Emp" value="<?php echo $Contractor_Emp_select; ?>" autocomplete="off">
                            </div>  
                            
                            <div class="modal" id="Contractor">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                    
                                    <!-- Modal body -->
                                    <div class="modal-body">
                                        <div class="table-responsive-modal">
                                            <table class="table table-striped" id="TableModal">
                                                <thead>
                                                <tr>
                                                    <th>เลขที่ใบรับงานรับเหมา <input type="text" class="form-control search-input" onkeyup="filterTable(0)" placeholder="ค้นหา..."></th>
                                                    <th>วันที่รับงานรับเหมา <input type="text" class="form-control search-input" onkeyup="filterTable(1)" placeholder="ค้นหา..."></th>
                                                    <th>รับงานเหมาโดย <input type="text" class="form-control search-input" onkeyup="filterTable(2)" placeholder="ค้นหา..."></th>
                                                    <th style="text-align: center;"><h4>Tools</h4></th>
                                                    
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                    $sql_check_date = "SELECT * FROM receive_contractored";
                                                    $result_check_date = mysqli_query($conn, $sql_check_date);
                                                    if (mysqli_num_rows($result_check_date) > 0) {
                                                        while($row_select = mysqli_fetch_assoc($result_check_date)) { 
                                                ?>
                                                <tr>
                                                    <td><?php echo $row_select["Contractor_No"];?></td>
                                                    <td><?php echo $row_select["Contractor_Date"];?></td>
                                                    <td><?php echo $row_select["Contractor_Emp"];?></td>
                                                    <td style="text-align: center;">
                                                        <form method="POST">
                                                            <input type="hidden" name="Contractor_No" value="<?php echo $row_select["Contractor_No"]; ?>">
                                                            <button type="submit" class="btn btn-success" name="select" data-bs-toggle="tooltip" title="โหลดข้อมูล"><i class="bi bi-download"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    </div>
                                </div>
                            </div>
                            
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="form-label mb-0">หมายเหตุ :</p> 
                    <textarea class="form-control" rows="3" name="Note" id="Note" autocomplete="off"></textarea>
                </div>
            </div>
            <br>
            
            <div class="row container px-5 pt-lg-5  pb-lg-5" style="background-color: white; max-height: 100%; border-radius: 20px;">               
                <div class="col-lg-12">
                    <?php
                        if (isset($_POST['submit_barcode'])) {
                            $Quantity = $_POST["Quantity"];
                            $Barcode_ID = $_POST['Barcode_ID'];
                            $Contractor_Emp_Value = $_POST['Contractor_Emp_Value'];
                            $Note_Value = $_POST['Note_Value'];
                            $Contractor_No = $_POST['Contractor_No'];
                            $Date = $_POST['Date'];
                            $Time = date("H:i:s");
                            
                            $sql_check_Barcode_null = "SELECT COUNT(*) FROM data_send WHERE Barcode_ID LIKE '". trim($Barcode_ID) ."' ";
                            $result_check_barcode_null = mysqli_query($conn, $sql_check_Barcode_null);
                            if (mysqli_num_rows($result_check_barcode_null) > 0) {
                                while($row_check_barcode_null = mysqli_fetch_assoc($result_check_barcode_null)) {
                                    $null = $row_check_barcode_null["COUNT(*)"];
                                }
                            }
                            

                            $sql_check_contractor = "SELECT * FROM data_received WHERE Contractor_No LIKE '". trim($Contractor_No) ."' AND Barcode_ID LIKE '". trim($Barcode_ID) ."' ";
                            $result_check_contractor = mysqli_query($conn, $sql_check_contractor);
                            if (mysqli_num_rows($result_check_contractor) > 0) {
                                ?>
                                <script>
                                        swal({
                                            title: "เลขที่บาร์โค้ดซ้ำกัน",
                                            icon: "error",
                                            button: true,
                                        });
                                    </script>
                                <?php
                            } else if ($null == 0){
                                 ?>
                                    <script>
                                        swal({
                                            title: "เลขที่บาร์โค้ดไม่ได้สแกนส่ง",
                                            icon: "error",
                                            button: true,
                                        });
                                    </script>
                                <?php
                            }else if($Contractor_No == '' || $Date == '' || $Contractor_Emp_Value == ''){
                                ?>
                                <script>
                                    swal({
                                        title: "กรุณากรอกข้อมูลให้ครบถ้วน",
                                        icon: "error",
                                        button: true,
                                    });
                                </script>
                                <?php
                            } else if ($Contractor_No_IN == ''){
                                $sql_check_send = "SELECT * FROM data_send WHERE Barcode_ID LIKE '" . trim($Barcode_ID) . "'";
                                $result_check_send = mysqli_query($conn, $sql_check_send);
                                if (mysqli_num_rows($result_check_send) > 0) {
                                    $sql_insert = "INSERT INTO receive_contractored(Contractor_No, Contractor_Date, Contractor_Emp) VALUES ('$Contractor_No','$Date', '$Contractor_Emp_Value')";
                                    if (mysqli_query($conn, $sql_insert)) {
                                        //echo "New record created successfully";
                                        header("Refresh:0");
                                        $_SESSION["Contractor_No"] = "$Contractor_No";
                                    } else {
                                        echo "Error: " . $sql_insert . "<br>" . mysqli_error($conn);
                                    }
                                    $sql_insert_im = "INSERT INTO data_received(Contractor_No ,Barcode_ID, Note, Tied, Quantity, Date, Time) VALUES (UPPER('$Contractor_No'), UPPER('$Barcode_ID'), '$Note_Value', '$Count_tied', '$Quantity', '$Date','$Time')";
                                    if (mysqli_query($conn, $sql_insert_im)) {
                                        // echo "New record created successfully";
                                        header("Refresh:0");
                                        $_SESSION["Contractor_No"] = "$Contractor_No";
                                    } else {
                                        echo "Error: " . $sql_insert_im . "<br>" . mysqli_error($conn);
                                        echo $sql_insert_im;
                                    }
                                    $sql_update = "UPDATE data_send SET Status = 'Received' WHERE Barcode_ID = '" . trim($Barcode_ID) . "'";
                                    if (mysqli_query($conn, $sql_update)) {
                                    // echo "Record updated successfully";
                                    header("Refresh:0");
                                    $_SESSION["Contractor_No"] = "$Contractor_No";
                                    } else {
                                    echo "Error updating record: " . mysqli_error($conn);
                                    }
                                }
                            } else if ($Contractor_No_IN != ''){
                                $sql_insert_im = "INSERT INTO data_received(Contractor_No,Barcode_ID, Note, Tied, Quantity, Date, Time) VALUES (UPPER('$Contractor_No'), UPPER('$Barcode_ID'), '$Note_Value', '$Count_tied', '$Quantity', '$Date','$Time')";
                                if (mysqli_query($conn, $sql_insert_im)) {
                                    header("Refresh:0");
                                } else {
                                    echo "Error: " . $sql_insert_im . "<br>" . mysqli_error($conn);
                                }
                                $sql_update = "UPDATE data_send SET Status = 'Received' WHERE Barcode_ID = '" . trim($Barcode_ID) . "'";
                                if (mysqli_query($conn, $sql_update)) {
                                // echo "Record updated successfully";
                                header("Refresh:0");
                                $_SESSION["Contractor_No"] = "$Contractor_No";
                                } else {
                                echo "Error updating record: " . mysqli_error($conn);
                                }
                            }
                        } 
                    ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-2">
                                <p class="form-label mb-4 mt-2" style="text-align: right;">เลขที่บาร์โค้ด :</p> 
                            </div>
                            
                            <div class="col-3">
                                <input type="text" class="form-control form-control-lg mb-2 Upper" id="Barcode_ID" name="Barcode_ID" autocomplete="off" autofocus>
                                <input type="hidden" class="form-control form-control-sm mb-2" id="Contractor_Emp_Value" name="Contractor_Emp_Value" value="<?php echo $Contractor_Emp_select; ?>" autocomplete="off" readonly>
                                <input type="hidden" class="form-control form-control-sm mb-2" id="Contractor_No" name="Contractor_No" value="<?php echo $Contractor_No_IN; ?>" autocomplete="off" readonly>
                                <input type="hidden" class="form-control form-control-sm mb-2" id="Date" name="Date" value="<?php echo $Contractor_Date_select; ?>" autocomplete="off" readonly>
                                <input type="hidden" class="form-control form-control-sm mb-2" id="Note_Value" name="Note_Value" autocomplete="off" readonly>       
                            </div>
                            <div class="col-1">
                                <p class="form-label mb-4 mt-2" style="text-align: right;">จำนวน </p> 
                            </div>
                            <div class="col-1">
                                <input type="text" class="form-control form-control mb-2 Upper" id="Quantity" name="Quantity" style="text-align: center;" autocomplete="off" value="<?php echo $Quantity_select; ?>" >
                            </div>
                            <div class="col-1">
                                <p class="form-label mb-4 mt-2" style="font-size: bold;">ตัว/มัด</p> 
                            </div>
                            <div class="col-2">
                                <h5 class="form-label mb-4 mt-2" style="text-align: right; font-size: 20px;"><b>จำนวนตัว</b></h5> 
                            </div>
                            <div class="col-2">
                                <h1 style="text-align: left;"><b><?php echo $Total_Count; ?></b></h1>
                            </div>
                        </div>
                        <button type="submit" name="submit_barcode" hidden></button>
                    </form>
                </div>
            </div>
        </div>
        <br>
        <div class="container pt-lg-5 pb-lg-5 px-lg-5" style="background-color: white; max-height: 100%; border-radius: 20px;">
            <h2 style="text-align: center;"><strong>รายการรับงานรับเหมา</strong> </h2>
                            
                <table id="tblCustomers" hidden>
                    <tr>
                        <th>Contractor_No</th>
                        <th>Contractor_Emp</th>
                        <th>Barcode_ID</th>
                        <th>Contractor_Send</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Tied</th>
                        <th>Quantity</th>
                    </tr>
                    <?php
                        if(!empty($_SESSION["Contractor_No"])){
                            $Total_Count = '';
                            $sql_count = "SELECT * FROM data_received WHERE Contractor_No = '". $_SESSION["Contractor_No"] ."'";
                            $result_count = mysqli_query($conn, $sql_count);
                            $row_count = mysqli_fetch_assoc($result_count);
                            if(!empty($row_count)){
                                $Num_Q = $row_count["Quantity"];
                                if ($result_count) {
                                    $Total_Count = mysqli_num_rows($result_count) * $Num_Q; // นับแถวจากผลลัพธ์
                                } else {
                                    echo "Error: " . $sql . "<br>" . mysqli_error($con);
                                    
                                }
                            }
                            $sql = "SELECT data_send.Contractor_No AS Contractor_send, receive_contractored.Contractor_Emp AS Contractor_Emp_re, data_received.* FROM data_received INNER JOIN data_send ON data_received.Barcode_ID = data_send.Barcode_ID INNER JOIN receive_contractored ON data_received.Contractor_No = receive_contractored.Contractor_No WHERE receive_contractored.Contractor_No LIKE '". $_SESSION["Contractor_No"] ."' ORDER BY receive_contractored.Contractor_No";
                            $result = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    $a = $row["Contractor_No"];
                    ?>
                    <tr>
                        <td><?php echo $row["Contractor_No"]; ?></td>
                        <td><?php echo $row["Contractor_Emp_re"]; ?></td>
                        <td><?php echo $row["Barcode_ID"]; ?></td>
                        <td><?php echo $row["Contractor_send"]; ?></td>
                        <td><?php echo $row["Date"]; ?></td>
                        <td><?php echo $row["Time"]; ?></td>
                        <td style="text-align: center;"><?php echo $row["Tied"]; ?></td>
                        <td style="text-align: center;"><?php echo $row["Quantity"]; ?></td>      
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>Total</td>
                        <td style="text-align: center;"><?php echo $Total_Count; ?></td>
                </table>
     
                
                <?php
                    if(!empty($_SESSION["Contractor_No"])){
                 ?>
                <span style="font-size: 20px; font-weight: bold;">Expot : </span><button class="btn btn-success mb-2 excel-bt"  name="Export" onclick="Export()"><i class="bi bi-file-earmark-excel-fill"></i> Excel</button>
                <?php
                    }
                ?>
                

            <div class="table-responsive">
                <table class="table table-striped" id="TableSelect">
                    <thead>
                    <tr>
                        <th>เลขที่บาร์โค้ด <input type="text" class="form-control form-control-sm search-input-select" onkeyup="filterTable_select(0)" placeholder="ค้นหา..."></th>
                        <th>มัดที่ <input type="text" class="form-control form-control-sm search-input-select" onkeyup="filterTable_select(1)" placeholder="ค้นหา..."></th>
                        <th>เลขที่ใบส่งงานรับเหมา <input type="text" class="form-control form-control-sm search-input-select" onkeyup="filterTable_select(2)" placeholder="ค้นหา..."></th>
                        <th>หมายเหตุ <input type="text" class="form-control form-control-sm search-input-select" onkeyup="filterTable_select(3)" placeholder="ค้นหา..."></th>
                        <th>Date <input type="text" class="form-control form-control-sm search-input-select" onkeyup="filterTable_select(4)" placeholder="ค้นหา..."></th>
                        <th>Time <input type="text" class="form-control form-control-sm search-input-select" onkeyup="filterTable_select(5)" placeholder="ค้นหา..."></th>
                        <th style="text-align: center;"><h4>Tools</h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                        $sql_check_date = "SELECT data_send.Contractor_No AS Contractor_send, data_received.* FROM data_received INNER JOIN data_send ON data_received.Barcode_ID = data_send.Barcode_ID WHERE data_received.Contractor_No = '". $Contractor_No_IN ."' ";
                        $result_check_date = mysqli_query($conn, $sql_check_date);
                        if (mysqli_num_rows($result_check_date) > 0) {
                            while($row_select = mysqli_fetch_assoc($result_check_date)) { 
                                if($Contractor_No_IN != ''){
                    ?>
                    <tr>
                        <td><?php echo $row_select["Barcode_ID"];?></td>
                        <td><?php echo $row_select["Tied"];?></td>
                        <td><?php echo $row_select["Contractor_send"]; ?></td>
                        <td class="limited-td" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php  echo $row_select["Note"]; ?>" ><?php echo $row_select["Note"];?></td>
                        <td><?php echo $row_select["Date"];?></td> 
                        <td><?php echo $row_select["Time"];?></td> 
                        <td style="text-align: center;">
                            <form method="POST">
                                <input type="hidden" name="Contractor_No" value="<?php echo $row_select["Contractor_No"]; ?>">
                                <input type="hidden" name="Barcode_ID" value="<?php echo $row_select["Barcode_ID"]; ?>">
                                <button type="submit" class="btn btn-danger" name="Delete" data-bs-toggle="tooltip" title="ลบ!!"><i class="bi bi-x-octagon"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php
                                }else{
                    ?>
                        <td><td>
                        <td><td>
                        <td><td>
                        <td><td>
                        <td><td>
                        <td><td>
                        <td><td>
                        <td><td>
                        <td><td>
                        <td><td>
                    <?php
                                }
                            }
                        }
                    ?>
                    </tbody>
                </table>
            </div>
        <div>
    </body>
</html>

<script>
    // เลือก element ทั้งสองตัวจาก id
    const input1 = document.getElementById('Contractor_Emp');
    const input2 = document.getElementById('Contractor_Emp_Value');

    // เพิ่ม Event Listener เมื่อมีการกดปุ่ม (keyup) หรือพิมพ์ใน input1
    input1.addEventListener('keyup', function() {
        // กำหนดค่า (value) ของ input2 ให้เท่ากับค่าของ input1
        input2.value = input1.value;
    });

    const input3 = document.getElementById('Note');
    const input4 = document.getElementById('Note_Value');

    // เพิ่ม Event Listener เมื่อมีการกดปุ่ม (keyup) หรือพิมพ์ใน input3
    input3.addEventListener('keyup', function() {
        // กำหนดค่า (value) ของ input4 ให้เท่ากับค่าของ input3
        input4.value = input3.value;
    });

    function filterTable(columnIndex) {
    // columnIndex คือ index ของ TH/TD ที่ต้องการค้นหา (0, 1, 2, ...)

        var input, filter, table, tr, td, i, txtValue;
        // เลือก input field เฉพาะของคอลัมน์นั้นๆ
        input = document.getElementsByClassName("search-input")[columnIndex];
        filter = input.value.toUpperCase();
        table = document.getElementById("TableModal");
        tr = table.getElementsByTagName("tr");

        // วนลูปผ่านทุกแถวในตาราง (ยกเว้นแถวหัวตาราง)
        for (i = 1; i < tr.length; i++) {
            // เลือก TD ในแถวนั้นๆ ตาม columnIndex
            td = tr[i].getElementsByTagName("td")[columnIndex];
            if (td) {
                txtValue = td.textContent || td.innerText;
                // ตรวจสอบว่ามีคำค้นหาตรงกับเนื้อหาใน TD หรือไม่
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = ""; // แสดงแถว
                } else {
                    tr[i].style.display = "none"; // ซ่อนแถว
                }
            }
        }
    }

    function filterTable_select(columnIndex) {
    // columnIndex คือ index ของ TH/TD ที่ต้องการค้นหา (0, 1, 2, ...)

        var input, filter, table, tr, td, i, txtValue;
        // เลือก input field เฉพาะของคอลัมน์นั้นๆ
        input = document.getElementsByClassName("search-input-select")[columnIndex];
        filter = input.value.toUpperCase();
        table = document.getElementById("TableSelect");
        tr = table.getElementsByTagName("tr");

        // วนลูปผ่านทุกแถวในตาราง (ยกเว้นแถวหัวตาราง)
        for (i = 1; i < tr.length; i++) {
            // เลือก TD ในแถวนั้นๆ ตาม columnIndex
            td = tr[i].getElementsByTagName("td")[columnIndex];
            if (td) {
                txtValue = td.textContent || td.innerText;
                // ตรวจสอบว่ามีคำค้นหาตรงกับเนื้อหาใน TD หรือไม่
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = ""; // แสดงแถว
                } else {
                    tr[i].style.display = "none"; // ซ่อนแถว
                }
            }
        }
    }

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
    });

</script>
<script type="text/javascript">
    let CN = "<?php echo $a; ?>";
    function Export() {
        $("#tblCustomers").table2excel({
            filename: "ContractorExcel-"+ CN +".xls"
        });
    }
</script>