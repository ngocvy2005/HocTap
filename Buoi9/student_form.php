<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sinh Viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 800px;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(to right, #4A00E0, #8E2DE2);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .content {
            padding: 40px;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-group {
            flex: 1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }

        .required::after {
            content: " *";
            color: #ff4757;
        }

        .form-control {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #4A00E0;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(74, 0, 224, 0.1);
        }

        .form-control:hover {
            border-color: #b5b5b5;
        }

        .btn-container {
            display: flex;
            gap: 15px;
            margin-top: 40px;
        }

        .btn {
            flex: 1;
            padding: 18px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-submit {
            background: linear-gradient(to right, #4A00E0, #8E2DE2);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(74, 0, 224, 0.25);
        }

        .btn-reset {
            background-color: #f8f9fa;
            color: #333;
            border: 2px solid #e0e0e0;
        }

        .btn-reset:hover {
            background-color: #e9ecef;
            border-color: #ced4da;
        }

        .btn-icon {
            font-size: 1.2rem;
        }

        /* Message Styling */
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: none;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }

        .info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
            display: block;
        }

        /* Student List */
        .student-list {
            margin-top: 50px;
            border-top: 2px solid #f0f0f0;
            padding-top: 30px;
        }

        .student-list h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th {
            background: linear-gradient(to right, #4A00E0, #8E2DE2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #6c757d;
            font-style: italic;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 0.9rem;
            border-top: 1px solid #f0f0f0;
            margin-top: 30px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 20px;
            }
            
            .btn-container {
                flex-direction: column;
            }
            
            .content {
                padding: 25px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }

        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-user-graduate"></i> THÊM SINH VIÊN MỚI</h1>
            <p>Quản lý thông tin sinh viên - Hệ thống đào tạo</p>
        </div>

        <div class="content">
            <?php
            // Xử lý form
            $message = "";
            $message_type = "";
            
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Kết nối database
                $servername = "localhost";
                $username = "root";
                $password = "";
                $database = "student_management";
                
                $conn = new mysqli($servername, $username, $password, $database);
                
                if ($conn->connect_error) {
                    $message = "Lỗi kết nối database: " . $conn->connect_error;
                    $message_type = "error";
                } else {
                    // Lấy và làm sạch dữ liệu
                    $ma_sv = trim($_POST['ma_sv']);
                    $ho_ten = trim($_POST['ho_ten']);
                    $lop = trim($_POST['lop']);
                    
                    // Kiểm tra dữ liệu
                    if (empty($ma_sv) || empty($ho_ten) || empty($lop)) {
                        $message = "Vui lòng điền đầy đủ thông tin!";
                        $message_type = "error";
                    } else {
                        // Kiểm tra mã sinh viên đã tồn tại chưa
                        $check_sql = "SELECT id FROM sinhvien WHERE ma_sv = ?";
                        $stmt = $conn->prepare($check_sql);
                        $stmt->bind_param("s", $ma_sv);
                        $stmt->execute();
                        $stmt->store_result();
                        
                        if ($stmt->num_rows > 0) {
                            $message = "Mã sinh viên đã tồn tại!";
                            $message_type = "error";
                        } else {
                            // Thêm sinh viên vào database
                            $insert_sql = "INSERT INTO sinhvien (ma_sv, ho_ten, lop) VALUES (?, ?, ?)";
                            $insert_stmt = $conn->prepare($insert_sql);
                            $insert_stmt->bind_param("sss", $ma_sv, $ho_ten, $lop);
                            
                            if ($insert_stmt->execute()) {
                                $message = "Thêm sinh viên thành công!";
                                $message_type = "success";
                                
                                // Clear form sau khi submit thành công
                                echo '<script>
                                    setTimeout(function() {
                                        document.getElementById("studentForm").reset();
                                    }, 100);
                                </script>';
                            } else {
                                $message = "Lỗi khi thêm sinh viên: " . $conn->error;
                                $message_type = "error";
                            }
                            $insert_stmt->close();
                        }
                        $stmt->close();
                    }
                    $conn->close();
                }
            }
            
            // Hiển thị message nếu có
            if (!empty($message)) {
                echo '<div class="message ' . $message_type . '">';
                echo '<i class="fas fa-' . ($message_type == 'success' ? 'check-circle' : 'exclamation-circle') . '"></i> ';
                echo $message;
                echo '</div>';
            }
            ?>

            <form id="studentForm" method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="ma_sv" class="required">
                            <i class="fas fa-id-card"></i> Mã sinh viên
                        </label>
                        <input type="text" 
                               id="ma_sv" 
                               name="ma_sv" 
                               class="form-control" 
                               placeholder="VD: SV001, B20DCCN001"
                               maxlength="20"
                               required>
                        <small style="color: #6c757d; font-size: 0.85rem; margin-top: 5px; display: block;">
                            Mã duy nhất, không trùng lặp
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="ho_ten" class="required">
                            <i class="fas fa-user"></i> Họ và tên
                        </label>
                        <input type="text" 
                               id="ho_ten" 
                               name="ho_ten" 
                               class="form-control" 
                               placeholder="Nguyễn Văn A"
                               maxlength="100"
                               required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="lop" class="required">
                            <i class="fas fa-users"></i> Lớp
                        </label>
                        <input type="text" 
                               id="lop" 
                               name="lop" 
                               class="form-control" 
                               placeholder="VD: D20CQCN01-B, CTK44"
                               maxlength="50"
                               required>
                        <small style="color: #6c757d; font-size: 0.85rem; margin-top: 5px; display: block;">
                            Tên lớp theo quy định của trường
                        </small>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-plus btn-icon"></i> THÊM SINH VIÊN
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-redo btn-icon"></i> NHẬP LẠI
                    </button>
                </div>
            </form>

            <div class="student-list">
                <h2><i class="fas fa-list"></i> DANH SÁCH SINH VIÊN HIỆN CÓ</h2>
                <div class="table-container">
                    <?php
                    // Hiển thị danh sách sinh viên
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $database = "student_management";
                    
                    $conn = new mysqli($servername, $username, $password, $database);
                    
                    if ($conn->connect_error) {
                        echo "<p class='empty-message'>Không thể kết nối database</p>";
                    } else {
                        $sql = "SELECT ma_sv, ho_ten, lop, ngay_tao FROM sinhvien ORDER BY ngay_tao DESC";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            echo "<table>";
                            echo "<tr>";
                            echo "<th>STT</th>";
                            echo "<th>Mã SV</th>";
                            echo "<th>Họ tên</th>";
                            echo "<th>Lớp</th>";
                            echo "<th>Ngày thêm</th>";
                            echo "</tr>";
                            
                            $stt = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $stt++ . "</td>";
                                echo "<td><strong>" . htmlspecialchars($row['ma_sv']) . "</strong></td>";
                                echo "<td>" . htmlspecialchars($row['ho_ten']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['lop']) . "</td>";
                                echo "<td>" . date("d/m/Y H:i", strtotime($row['ngay_tao'])) . "</td>";
                                echo "</tr>";
                            }
                            
                            echo "</table>";
                        } else {
                            echo "<p class='empty-message'>Chưa có sinh viên nào. Hãy thêm sinh viên đầu tiên!</p>";
                        }
                        
                        $conn->close();
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="footer">
            <p><i class="fas fa-laptop-code"></i> Hệ thống Quản lý Sinh viên | PHP & MySQL</p>
            <p>© 2025 - Phát triển bởi Vũ Ngọc Vy</p>
        </div>
    </div>

    <script>
        // Thêm hiệu ứng loading khi submit form
        document.getElementById('studentForm').addEventListener('submit', function() {
            const submitBtn = this.querySelector('.btn-submit');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<div class="loading"></div> Đang xử lý...';
            submitBtn.disabled = true;
            
            // Tự động reset sau 3 giây nếu có lỗi
            setTimeout(function() {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
        
        // Auto focus vào ô mã sinh viên
        document.getElementById('ma_sv').focus();
        
        // Hiệu ứng khi reset form
        document.querySelector('.btn-reset').addEventListener('click', function() {
            document.getElementById('ma_sv').focus();
        });
    </script>
</body>
</html>