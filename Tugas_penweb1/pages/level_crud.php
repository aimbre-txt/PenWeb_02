<!-- Level CRUD Page -->
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-layer-group"></i> Level Management
        </h2>
        
        <?php
        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'create':
                        $nama = $_POST['nama'];
                        if (create_level($nama)) {
                            echo '<div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Level created successfully!
                            </div>';
                        } else {
                            echo '<div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Error creating level!
                            </div>';
                        }
                        break;
                        
                    case 'update':
                        $id = $_POST['id'];
                        $nama = $_POST['nama'];
                        if (update_level($id, $nama)) {
                            echo '<div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Level updated successfully!
                            </div>';
                        } else {
                            echo '<div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Error updating level!
                            </div>';
                        }
                        break;
                        
                    case 'delete':
                        $id = $_POST['id'];
                        if (delete_level($id)) {
                            echo '<div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Level deleted successfully!
                            </div>';
                        } else {
                            echo '<div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Error deleting level!
                            </div>';
                        }
                        break;
                }
            }
        }
        
        // Get all levels
        $levels = get_levels();
        $edit_level = null;
        
        // Check if editing
        if (isset($_GET['edit'])) {
            $edit_level = get_level($_GET['edit']);
        }
        ?>
        
        <!-- Add/Edit Level Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>
                    <?php echo $edit_level ? '<i class="fas fa-edit"></i> Edit Level' : '<i class="fas fa-plus"></i> Add New Level'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?php echo $edit_level ? 'update' : 'create'; ?>">
                    <?php if ($edit_level): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_level['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">Level Name</label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               value="<?php echo $edit_level ? htmlspecialchars($edit_level['nama']) : ''; ?>" 
                               placeholder="e.g., SMA - Sekolah Menengah Atas" required>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_level ? 'Update' : 'Save'; ?>
                        </button>
                        <?php if ($edit_level): ?>
                            <a href="index.php?page=level_crud" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Levels Table -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> All Levels</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Level Name</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($levels) > 0): ?>
                                <?php foreach ($levels as $level): ?>
                                    <tr>
                                        <td><?php echo $level['id']; ?></td>
                                        <td><?php echo htmlspecialchars($level['nama']); ?></td>
                                        <td><?php echo date('d M Y H:i', strtotime($level['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="index.php?page=level_crud&edit=<?php echo $level['id']; ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $level['id']; ?>">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="deleteModal<?php echo $level['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirm Delete</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete this level?</p>
                                                    <p><strong><?php echo htmlspecialchars($level['nama']); ?></strong></p>
                                                    <p class="text-warning">
                                                        <i class="fas fa-exclamation-triangle"></i> 
                                                        This action cannot be undone and will also delete all related studies!
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form method="POST" action="" class="d-inline">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $level['id']; ?>">
                                                        <button type="submit" class="btn btn-danger">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No levels found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        Total levels: <?php echo count($levels); ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
