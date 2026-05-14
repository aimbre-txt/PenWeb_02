<!-- Navigation Menu -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?page=home">
            <i class="fas fa-home"></i> MyWeb
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>" href="index.php?page=home">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'about') ? 'active' : ''; ?>" href="index.php?page=about">
                        <i class="fas fa-user"></i> About Me
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'contact') ? 'active' : ''; ?>" href="index.php?page=contact">
                        <i class="fas fa-envelope"></i> Contact Me
                    </a>
                </li>
                
                <!-- My Studies Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo (in_array($page, ['level_crud', 'studies_crud'])) ? 'active' : ''; ?>" 
                       href="#" id="studiesDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-graduation-cap"></i> My Studies
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item <?php echo ($page == 'level_crud') ? 'active' : ''; ?>" 
                               href="index.php?page=level_crud">
                                <i class="fas fa-layer-group"></i> Level
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?php echo ($page == 'studies_crud') ? 'active' : ''; ?>" 
                               href="index.php?page=studies_crud">
                                <i class="fas fa-book"></i> Studies
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            
            <!-- Right side menu -->
            <ul class="navbar-nav">
                <?php if ($is_logged_in): ?>
                    <!-- User is logged in -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user_name); ?>
                            <span class="badge bg-secondary ms-1"><?php echo htmlspecialchars($user_role); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?page=logout">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- User is not logged in -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page == 'login') ? 'active' : ''; ?>" href="index.php?page=login">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
