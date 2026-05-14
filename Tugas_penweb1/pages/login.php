<!-- Halaman Login -->
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center">
                <h4><i class="fas fa-sign-in-alt"></i> Login</h4>
            </div>
            <div class="card-body">
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $username = $_POST['username'];
                    $password = $_POST['password'];
                    
                    if (login_user($username, $password)) {
                        echo '<script>window.location.href="index.php?page=home";</script>';
                        exit();
                    } else {
                        echo '<div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> Username atau password salah
                        </div>';
                    }
                }
                ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <hr>
                
                <div class="text-center">
                    <small class="text-muted">
                        Kredensial default:<br>
                        Username: <strong>admin</strong><br>
                        Password: <strong>admin123</strong>
                    </small>
                </div>
            </div>
        </div>
        
        <div class="alert alert-info mt-3">
            <h6><i class="fas fa-info-circle"></i> Mengapa Login?</h6>
            <p class="mb-0">
                Login diperlukan untuk mengakses fitur manajemen Studi di mana Anda dapat:
            </p>
            <ul class="mb-0">
                <li>Mengelola tingkat pendidikan (TK, SD, SMP, dll.)</li>
                <li>Menambah, mengedit, dan menghapus data studi</li>
                <li>Mengupload foto sekolah</li>
                <li>Melacak perjalanan pendidikan Anda</li>
            </ul>
        </div>
    </div>
</div>
