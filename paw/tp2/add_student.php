<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type
header('Content-Type: text/html; charset=utf-8');

// Initialize variables
$errors = [];
$success = false;
$student_id = $name = $group = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and validate form data
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $group = trim($_POST['group'] ?? '');
    
    // Validation
    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $student_id)) {
        $errors[] = "Student ID can only contain letters and numbers.";
    }
    
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (!preg_match('/^[a-zA-Z\s\-]+$/', $name)) {
        $errors[] = "Name can only contain letters, spaces, and hyphens.";
    }
    
    if (empty($group)) {
        $errors[] = "Group is required.";
    }
    
    // If no validation errors, process the data
    if (empty($errors)) {
        try {
            // Load existing students from JSON file
            $students = [];
            $filename = 'students.json';
            
            if (file_exists($filename)) {
                $json_data = file_get_contents($filename);
                if ($json_data !== false) {
                    $students = json_decode($json_data, true);
                    if ($students === null) {
                        // If JSON is invalid, start with empty array
                        $students = [];
                    }
                }
            }
            
            // Check if student ID already exists
            foreach ($students as $student) {
                if ($student['student_id'] === $student_id) {
                    $errors[] = "Student ID '$student_id' already exists.";
                    break;
                }
            }
            
            // If no duplicate student ID, add new student
            if (empty($errors)) {
                $new_student = [
                    'student_id' => $student_id,
                    'name' => $name,
                    'group' => $group,
                    'added_date' => date('Y-m-d H:i:s')
                ];
                
                $students[] = $new_student;
                
                // Save back to JSON file
                $json_result = json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                if ($json_result === false) {
                    throw new Exception('Failed to encode JSON data.');
                }
                
                if (file_put_contents($filename, $json_result) === false) {
                    throw new Exception('Failed to write to students.json file.');
                }
                
                $success = true;
                
                // Clear form fields after successful submission
                $student_id = $name = $group = '';
            }
            
        } catch (Exception $e) {
            $errors[] = "Error processing student data: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Attendance Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", "Segoe UI", Arial, sans-serif;
            padding: 20px;
            background: linear-gradient(135deg, #f5f6f7, #e0e5eb);
            color: #2f3542;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #1e3799;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .nav {
            text-align: center;
            margin-bottom: 30px;
        }

        .nav a {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(90deg, #70a1ff, #1e90ff);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .nav a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 144, 255, 0.3);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2f3542;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ced6e0;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
            background: #f9fbfd;
        }

        input[type="text"]:focus {
            border-color: #1e90ff;
            outline: none;
            box-shadow: 0 0 8px rgba(30, 144, 255, 0.2);
        }

        .btn {
            background: linear-gradient(90deg, #70a1ff, #1e90ff);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
        }

        .error-list {
            background: #ffeaea;
            color: #c0392b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }

        .success {
            background: #d4f7d4;
            color: #27ae60;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #2ecc71;
            text-align: center;
            font-weight: 600;
        }

        .error-list ul {
            margin: 0;
            padding-left: 20px;
        }

        .student-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #70a1ff;
        }

        .student-info h3 {
            margin-top: 0;
            color: #1e3799;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Add New Student</h1>
        
        <div class="nav">
            <a href="attendance.html">← Back to Attendance System</a>
        </div>
        
        <?php if ($success): ?>
            <div class="success">
                ✅ Student has been added successfully!
                <div class="student-info">
                    <h3>Student Information:</h3>
                    <p><strong>Student ID:</strong> <?php echo htmlspecialchars($_POST['student_id'] ?? ''); ?></p>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_POST['name'] ?? ''); ?></p>
                    <p><strong>Group:</strong> <?php echo htmlspecialchars($_POST['group'] ?? ''); ?></p>
                    <p><strong>Added:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="error-list">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="student_id">Student ID:</label>
                <input type="text" id="student_id" name="student_id" 
                       value="<?php echo htmlspecialchars($student_id); ?>" 
                       placeholder="Enter student ID (letters and numbers only)"
                       required>
                <div class="error"><?php echo in_array("Student ID is required.", $errors) ? "Student ID is required." : ""; ?></div>
            </div>
            
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($name); ?>" 
                       placeholder="Enter full name"
                       required>
                <div class="error"><?php echo in_array("Name is required.", $errors) ? "Name is required." : ""; ?></div>
            </div>
            
            <div class="form-group">
                <label for="group">Group:</label>
                <input type="text" id="group" name="group" 
                       value="<?php echo htmlspecialchars($group); ?>" 
                       placeholder="Enter group name"
                       required>
                <div class="error"><?php echo in_array("Group is required.", $errors) ? "Group is required." : ""; ?></div>
            </div>
            
            <button type="submit" class="btn">Add Student</button>
        </form>

        <?php
        // Display existing students count
        if (file_exists('students.json')) {
            $json_data = file_get_contents('students.json');
            if ($json_data !== false) {
                $students = json_decode($json_data, true);
                if ($students !== null) {
                    echo '<div style="margin-top: 30px; text-align: center; color: #666; font-size: 14px;">';
                    echo 'Total students in system: <strong>' . count($students) . '</strong>';
                    echo '</div>';
                }
            }
        }
        ?>
    </div>
</body>
</html>