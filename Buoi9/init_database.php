<?php
$servername = "localhost";
$username = "root";
$password = "";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Tạo database nếu chưa tồn tại
$sql = "CREATE DATABASE IF NOT EXISTS student_management";
if ($conn->query($sql) === TRUE) {
    echo "Database 'student_management' đã sẵn sàng!<br>";
} else {
    echo "Lỗi tạo database: " . $conn->error . "<br>";
}

// Chọn database
$conn->select_db("student_management");

// Tạo bảng sinh viên
$sql = "CREATE TABLE IF NOT EXISTS sinhvien (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ma_sv VARCHAR(20) UNIQUE NOT NULL,
    ho_ten VARCHAR(100) NOT NULL,
    lop VARCHAR(50) NOT NULL,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'sinhvien' đã sẵn sàng!<br>";
} else {
    echo "Lỗi tạo table: " . $conn->error . "<br>";
}

$conn->close();
echo "<h3>Database đã được thiết lập thành công!</h3>";
echo '<a href="student_form.php">Đến trang thêm sinh viên</a>';
?>