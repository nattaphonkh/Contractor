// fiveserver.config.js
module.exports = {
    // ระบุพาธไปยัง php.exe ของ XAMPP
    php: "C:\\xampp\\php\\php.exe", 
    // ตั้งค่า proxy ไปยัง URL หลักของ XAMPP ของคุณ
    proxy: {
        "/": "http://localhost/Contractor/send_contractored.php" 
    }
};