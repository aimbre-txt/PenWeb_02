<!-- Footer with Alerts -->
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-md-4">
            <h5><i class="fas fa-info-circle"></i> About This Website</h5>
            <p class="mb-0">Aim Home Page built with Bootstrap 5 and PHP. Responsive design with modern UI components.</p>
        </div>
        <div class="col-md-4">
            <h5><i class="fas fa-code"></i> Technologies Used</h5>
            <p class="mb-0">
                <span class="badge bg-primary">Bootstrap 5</span>
                <span class="badge bg-info">PHP</span>
                <span class="badge bg-warning">MySQL</span>
                <span class="badge bg-success">Font Awesome</span>
            </p>
        </div>
        <div class="col-md-4">
            <h5><i class="fas fa-envelope"></i> Contact Info</h5>
            <p class="mb-0">
                <i class="fas fa-envelope"></i> bbaimibrahim@gmail.com<br>
                <i class="fas fa-phone"></i> +62 819-1800-1380
            </p>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-md-6">
            <h6><i class="fas fa-shield-alt"></i> Security Notice</h6>
            <p class="mb-0">This website uses secure authentication and protects your personal information.</p>
        </div>
        <div class="col-md-6">
            <h6><i class="fas fa-user-shield"></i> Privacy Policy</h6>
            <p class="mb-0">Your data is safe with us. We respect your privacy and follow data protection guidelines.</p>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <div class="row">
        <div class="col-md-12 text-center">
            <h6><i class="fas fa-star"></i> Website Status</h6>
            <p class="mb-0">
                <span class="badge bg-success">Online</span> 
                All systems operational | 
                Last updated: <?php echo date('d M Y H:i:s'); ?>
            </p>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<div class="bg-dark text-white text-center py-3">
    <p class="mb-0">
        &copy; <?php echo date('Y'); ?> Aim Home page. All rights reserved.
        <br>
        <small>
            Designed with <i class="fas fa-heart text-danger"></i> using Bootstrap 5
        </small>
    </p>
</div>
