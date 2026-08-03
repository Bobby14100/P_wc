<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_id = $_POST['course_id'];
    $folder_name = trim($_POST['folder_name']);
    $upload_type = $_POST['upload_type']; // 'video', 'pdf', or 'test'
    $title = trim($_POST['title']);
    $input_method = $_POST['input_method']; // 'url' or 'file'
    
    $content_url = "";

    // File Upload ya URL handle karne ka logic
    if ($input_method == 'url') {
        $content_url = trim($_POST['content_url']);
    } else {
        // Laptop se file upload logic
        if (isset($_FILES['content_file']) && $_FILES['content_file']['error'] == 0) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            $file_name = $_FILES['content_file']['name'];
            $file_tmp = $_FILES['content_file']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $new_file_name = "upload_" . time() . "_" . rand(1000, 9999) . "." . $file_ext;
            $upload_path = "uploads/" . $new_file_name;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $content_url = $upload_path;
            } else {
                $error_msg = "Failed to upload file to server!";
            }
        } else {
            $error_msg = "Please select a valid file from your device.";
        }
    }

    if (empty($error_msg)) {
        if ($upload_type == 'test') {
            $sql = "INSERT INTO tests (title, course_id) VALUES ('$title', '$course_id')";
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Mock Test created successfully inside course!'); window.location.href='admin_dashboard.php';</script>";
                exit();
            } else {
                $error_msg = "Error: " . $conn->error;
            }
        } else {
            $sql = "INSERT INTO course_contents (course_id, folder_name, title, type, content_url) VALUES ('$course_id', '$folder_name', '$title', '$upload_type', '$content_url')";
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Content uploaded successfully into folder!'); window.location.href='admin_dashboard.php';</script>";
                exit();
            } else {
                $error_msg = "Error: " . $conn->error;
            }
        }
    }
}

$courses = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pro Uploader with File & URL Choice - Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%); color: #333; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 30px; }
        
        .main-container { width: 100%; max-width: 650px; background: white; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); overflow: hidden; animation: fadeInUp 0.8s ease; }
        
        .form-header { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; padding: 35px; text-align: center; }
        .form-header h2 { font-size: 26px; margin-bottom: 8px; font-weight: 700; }
        .form-header p { font-size: 14px; color: #bfdbfe; }

        .form-body { padding: 40px; }
        
        .step-box { margin-bottom: 22px; transition: all 0.4s ease; }
        .hidden-step { display: none; opacity: 0; transform: translateY(15px); }
        
        label { font-weight: 700; display: block; margin-bottom: 8px; color: #1e293b; font-size: 14px; }
        select, input[type="text"], input[type="file"] { width: 100%; padding: 14px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 15px; outline: none; background: #f8fafc; transition: 0.3s; }
        select:focus, input[type="text"]:focus { border-color: #3b82f6; background: white; box-shadow: 0 0 0 4px rgba(59,130,246,0.15); }

        .file-box { border: 2px dashed #cbd5e1; padding: 15px; border-radius: 10px; background: #f8fafc; text-align: center; cursor: pointer; }
        .file-box:hover { border-color: #3b82f6; background: #f0fdf4; }

        .btn-submit { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; padding: 16px; border-radius: 12px; font-weight: bold; cursor: pointer; width: 100%; font-size: 18px; transition: 0.3s; box-shadow: 0 6px 20px rgba(16,185,129,0.4); margin-top: 15px; }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(16,185,129,0.6); }

        .back-link { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-weight: 600; transition: 0.2s; }
        .back-link:hover { color: #0a192f; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.5s ease forwards; }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="form-header">
            <h2>🎯 Pro Uploader (File Upload or URL)</h2>
            <p>Select Course ➔ Choose Folder ➔ Upload from Laptop or Paste URL</p>
        </div>

        <div class="form-body">
            <?php if(!empty($error_msg)) echo "<p style='color:red; margin-bottom:15px; text-align:center;'>$error_msg</p>"; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                
                <!-- STEP 1: Select Course -->
                <div class="step-box">
                    <label>Step 1: Select Course</label>
                    <select name="course_id" id="courseSelect" required onchange="showStep2()">
                        <option value="">-- Choose Course --</option>
                        <?php while($c = $courses->fetch_assoc()) { ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['title']); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- STEP 2: Folder / Chapter Name -->
                <div id="step2" class="step-box hidden-step">
                    <label>Step 2: Enter or Select Folder / Chapter Name</label>
                    <input type="text" name="folder_name" id="folderInput" placeholder="e.g. Chapter 1 - Indian Polity">
                </div>

                <!-- STEP 3: Content Type -->
                <div id="step3" class="step-box hidden-step">
                    <label>Step 3: What do you want to upload?</label>
                    <select name="upload_type" id="uploadType" required onchange="showStep4()">
                        <option value="">-- Select Content Type --</option>
                        <option value="video">🎥 Video Lecture</option>
                        <option value="pdf">📄 PDF Study Notes</option>
                        <option value="test">📝 Mock Test / Quiz</option>
                    </select>
                </div>

                <!-- STEP 4: Input Method & Upload -->
                <div id="step4" class="step-box hidden-step">
                    <label id="titleLabel">Step 4: Title</label>
                    <input type="text" name="title" id="contentTitle" placeholder="Enter title..." required>

                    <div id="methodBox" style="margin-top: 15px;">
                        <label>Step 5: Choose Upload Method</label>
                        <select name="input_method" id="inputMethod" required onchange="toggleInputMethod()">
                            <option value="url">🔗 Paste Web URL / Embed Link</option>
                            <option value="file">💻 Upload File Directly from Laptop (MP4 / PDF)</option>
                        </select>
                    </div>

                    <!-- URL Input Field -->
                    <div id="urlFieldBox" style="margin-top: 15px;">
                        <label>Paste Link / URL</label>
                        <input type="text" name="content_url" id="contentUrl" placeholder="Paste YouTube link or URL...">
                    </div>

                    <!-- Laptop File Upload Field -->
                    <div id="fileFieldBox" class="hidden-step" style="margin-top: 15px;">
                        <label>Select File from Device (PDF, MP4, etc.)</label>
                        <div class="file-box">
                            <input type="file" name="content_file" id="contentFile" style="border: none; background: transparent; padding: 0;">
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">🚀 Upload Successfully</button>
                </div>

            </form>

            <a href="admin_dashboard.php" class="back-link">← Back to Admin Dashboard</a>
        </div>
    </div>

    <script>
        function showStep2() {
            const course = document.getElementById('courseSelect').value;
            const step2 = document.getElementById('step2');
            if (course !== "") {
                step2.style.display = "block";
                step2.classList.add('fade-in');
                document.getElementById('folderInput').setAttribute('required', 'true');
            } else {
                step2.style.display = "none";
                document.getElementById('step3').style.display = "none";
                document.getElementById('step4').style.display = "none";
            }
        }

        document.getElementById('folderInput').addEventListener('input', function() {
            const step3 = document.getElementById('step3');
            if (this.value.trim() !== "") {
                step3.style.display = "block";
                step3.classList.add('fade-in');
            } else {
                document.getElementById('step3').style.display = "none";
                document.getElementById('step4').style.display = "none";
            }
        });

        function showStep4() {
            const type = document.getElementById('uploadType').value;
            const step4 = document.getElementById('step4');
            const titleLabel = document.getElementById('titleLabel');
            const methodBox = document.getElementById('methodBox');

            if (type !== "") {
                step4.style.display = "block";
                step4.classList.add('fade-in');

                if (type === 'video') {
                    titleLabel.innerText = "Step 4: Video Lecture Title";
                    methodBox.style.display = "block";
                } else if (type === 'pdf') {
                    titleLabel.innerText = "Step 4: PDF Notes Title";
                    methodBox.style.display = "block";
                } else if (type === 'test') {
                    titleLabel.innerText = "Step 4: Mock Test Title";
                    methodBox.style.display = "none"; // Test ke liye file/url ki zaroorat nahi
                    document.getElementById('urlFieldBox').style.display = "none";
                    document.getElementById('fileFieldBox').style.display = "none";
                }
            } else {
                step4.style.display = "none";
            }
        }

        function toggleInputMethod() {
            const method = document.getElementById('inputMethod').value;
            const urlBox = document.getElementById('urlFieldBox');
            const fileBox = document.getElementById('fileFieldBox');
            const contentUrl = document.getElementById('contentUrl');
            const contentFile = document.getElementById('contentFile');

            if (method === 'url') {
                urlBox.style.display = "block";
                fileBox.style.display = "none";
                contentUrl.setAttribute('required', 'true');
                contentFile.removeAttribute('required');
            } else {
                urlBox.style.display = "none";
                fileBox.style.display = "block";
                fileBox.classList.add('fade-in');
                contentFile.setAttribute('required', 'true');
                contentUrl.removeAttribute('required');
            }
        }
    </script>

</body>
</html>