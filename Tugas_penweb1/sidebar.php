<!-- Sidebar with List Group -->
<div class="sidebar">
    <h5 class="mb-3">
        <i class="fas fa-compass"></i> Quick Navigation
    </h5>
    
    <div class="list-group">
        <a href="index.php?page=home" class="list-group-item list-group-item-action <?php echo ($page == 'home') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Home
        </a>
        
        <a href="index.php?page=about" class="list-group-item list-group-item-action <?php echo ($page == 'about') ? 'active' : ''; ?>">
            <i class="fas fa-user"></i> About Me
        </a>
        
        <a href="index.php?page=contact" class="list-group-item list-group-item-action <?php echo ($page == 'contact') ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i> Contact Me
        </a>
        
        <div class="list-group-item">
            <strong><i class="fas fa-graduation-cap"></i> My Studies</strong>
        </div>
        
        <?php if ($is_logged_in): ?>
            <a href="index.php?page=level_crud" class="list-group-item list-group-item-action ms-3 <?php echo ($page == 'level_crud') ? 'active' : ''; ?>">
                <i class="fas fa-layer-group"></i> Level
            </a>
            
            <a href="index.php?page=studies_crud" class="list-group-item list-group-item-action ms-3 <?php echo ($page == 'studies_crud') ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> Studies
            </a>
        <?php else: ?>
            <div class="list-group-item ms-3 text-muted">
                <i class="fas fa-lock"></i> Login required
            </div>
        <?php endif; ?>
    </div>
    
    <?php if ($is_logged_in): ?>
        <hr class="my-3">
        
        <div class="card bg-light">
            <div class="card-body text-center">
                <i class="fas fa-user-circle fa-3x text-primary mb-2"></i>
                <h6 class="card-title"><?php echo htmlspecialchars($user_name); ?></h6>
                <span class="badge bg-primary"><?php echo htmlspecialchars($user_role); ?></span>
                <br><br>
                <a href="index.php?page=logout" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    <?php else: ?>
        <hr class="my-3">
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Login Required</strong><br>
            Please login to access the Studies management features.
        </div>
        
        <a href="index.php?page=login" class="btn btn-primary btn-sm w-100">
            <i class="fas fa-sign-in-alt"></i> Login Now
        </a>
    <?php endif; ?>
    
    <hr class="my-3">
    
    <div class="list-group">
        <div class="list-group-item">
            <strong><i class="fas fa-clock"></i> Latest Updates</strong>
        </div>
        <div class="list-group-item">
            <small class="text-muted">
                <i class="fas fa-calendar"></i> <?php echo date('d M Y'); ?><br>
                <i class="fas fa-user"></i> Website is ready to use
            </small>
        </div>
    </div>
</div>
