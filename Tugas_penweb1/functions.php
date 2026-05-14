<?php
// Authentication functions
function login_user($username, $password) {
    global $conn;
    
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            return true;
        }
    }
    return false;
}

function logout_user() {
    session_destroy();
    header('Location: index.php');
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// CRUD functions for Level
function get_levels() {
    global $conn;
    $sql = "SELECT * FROM level ORDER BY id";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_level($id) {
    global $conn;
    $sql = "SELECT * FROM level WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function create_level($nama) {
    global $conn;
    $sql = "INSERT INTO level (nama) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nama);
    return $stmt->execute();
}

function update_level($id, $nama) {
    global $conn;
    $sql = "UPDATE level SET nama = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nama, $id);
    return $stmt->execute();
}

function delete_level($id) {
    global $conn;
    $sql = "DELETE FROM level WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// CRUD functions for Studies
function get_studies() {
    global $conn;
    $sql = "SELECT s.*, l.nama as level_nama FROM studies s 
            LEFT JOIN level l ON s.idlevel = l.id 
            ORDER BY s.tahun_lulus DESC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_study($id) {
    global $conn;
    $sql = "SELECT s.*, l.nama as level_nama FROM studies s 
            LEFT JOIN level l ON s.idlevel = l.id 
            WHERE s.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function create_study($nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah) {
    global $conn;
    $sql = "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisis", $nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah);
    return $stmt->execute();
}

function update_study($id, $nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah) {
    global $conn;
    $sql = "UPDATE studies SET nama = ?, idlevel = ?, keterangan = ?, 
            tahun_lulus = ?, foto_sekolah = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisisi", $nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah, $id);
    return $stmt->execute();
}

function delete_study($id) {
    global $conn;
    $sql = "DELETE FROM studies WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// File upload function
function upload_file($file, $target_dir = "uploads/") {
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Check file type
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF files are allowed.'];
    }
    
    // Check file size (5MB max)
    if ($file["size"] > 5000000) {
        return ['success' => false, 'message' => 'File is too large. Maximum size is 5MB.'];
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ['success' => true, 'filename' => $new_filename];
    } else {
        return ['success' => false, 'message' => 'Error uploading file.'];
    }
}
?>
