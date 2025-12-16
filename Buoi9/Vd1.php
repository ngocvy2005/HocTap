<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>Danh sách sinh viên</h1>
    
    <?php
    // Thông tin kết nối CSDL
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "sv"; // Tên CSDL
    
    // Tạo kết nối
    $conn = new mysqli($servername, $username, $password, $database);
    
    // Kiểm tra kết nối
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }
    
    // Truy xuất dữ liệu từ bảng sinhvien
    $sql = "SELECT * FROM sinhvien"; // ĐẢM BẢO ĐÚNG TÊN TABLE
    $result = $conn->query($sql);
    
    // Kiểm tra lỗi truy vấn
    if ($result === false) {
        die("Lỗi truy vấn: " . $conn->error);
    }
    ?>
    
    <table>
        <tr>
            <th>ID_SV</th>
            <th>Họ tên SV</th>
            <th>Lớp</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['ID_SV']) . "</td>";
                echo "<td>" . htmlspecialchars($row['hoten']) . "</td>";
                echo "<td>" . htmlspecialchars($row['lop']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Không có dữ liệu</td></tr>";
        }
        
        // Đóng kết nối - CHỈ GỌI 1 LẦN
        $conn->close();
        ?>
    </table>
</body>
</html>