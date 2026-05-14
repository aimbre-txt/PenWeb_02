<!-- Studies CRUD Page -->
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-book"></i> Studies Management
        </h2>
        
        <?php
        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'create':
                        $nama = $_POST['nama'];
                        $idlevel = $_POST['idlevel'];
                        $keterangan = $_POST['keterangan'];
                        $tahun_lulus = $_POST['tahun_lulus'];
                        $foto_sekolah = '';
                        
                        // Handle file upload
                        if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] == 0) {
                            $upload_result = upload_file($_FILES['foto_sekolah']);
                            if ($upload_result['success']) {
                                $foto_sekolah = $upload_result['filename'];
                            } else {
                                echo '<div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle"></i> ' . $upload_result['message'] . '
                                </div>';
                                break;
                            }
                        }
                        
                        if (create_study($nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah)) {
                            echo '<div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Study record created successfully!
                            </div>';
                        } else {
                            echo '<div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Error creating study record!
                            </div>';
                        }
                        break;
                        
                    case 'update':
                        $id = $_POST['id'];
                        $nama = $_POST['nama'];
                        $idlevel = $_POST['idlevel'];
                        $keterangan = $_POST['keterangan'];
                        $tahun_lulus = $_POST['tahun_lulus'];
                        $foto_sekolah = $_POST['existing_foto'];
                        
                        // Handle file upload
                        if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] == 0) {
                            $upload_result = upload_file($_FILES['foto_sekolah']);
                            if ($upload_result['success']) {
                                $foto_sekolah = $upload_result['filename'];
                            } else {
                                echo '<div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle"></i> ' . $upload_result['message'] . '
                                </div>';
                                break;
                            }
                        }
                        
                        if (update_study($id, $nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah)) {
                            echo '<div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Study record updated successfully!
                            </div>';
                        } else {
                            echo '<div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Error updating study record!
                            </div>';
                        }
                        break;
                        
                    case 'delete':
                        $id = $_POST['id'];
                        if (delete_study($id)) {
                            echo '<div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Study record deleted successfully!
                            </div>';
                        } else {
                            echo '<div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Error deleting study record!
                            </div>';
                        }
                        break;
                }
            }
        }
        
        // Get all studies and levels
        $studies = get_studies();
        $levels = get_levels();
        $edit_study = null;
        
        // Check if editing
        if (isset($_GET['edit'])) {
            $edit_study = get_study($_GET['edit']);
        }
        ?>
        
        <!-- Add/Edit Study Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>
                    <?php echo $edit_study ? '<i class="fas fa-edit"></i> Edit Study' : '<i class="fas fa-plus"></i> Add New Study'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $edit_study ? 'update' : 'create'; ?>">
                    <?php if ($edit_study): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_study['id']; ?>">
                        <input type="hidden" name="existing_foto" value="<?php echo htmlspecialchars($edit_study['foto_sekolah']); ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Institution Name</label>
                            <input type="text" class="form-control" id="nama" name="nama" 
                                   value="<?php echo $edit_study ? htmlspecialchars($edit_study['nama']) : ''; ?>" 
                                   placeholder="e.g., Universitas Indonesia" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="idlevel" class="form-label">Education Level</label>
                            <select class="form-select" id="idlevel" name="idlevel" required>
                                <option value="">Select Level</option>
                                <?php foreach ($levels as $level): ?>
                                    <option value="<?php echo $level['id']; ?>" 
                                            <?php echo ($edit_study && $edit_study['idlevel'] == $level['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($level['nama']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tahun_lulus" class="form-label">Graduation Year</label>
                            <input type="number" class="form-control" id="tahun_lulus" name="tahun_lulus" 
                                   value="<?php echo $edit_study ? htmlspecialchars($edit_study['tahun_lulus']) : ''; ?>" 
                                   placeholder="e.g., 2023" min="1950" max="<?php echo date('Y'); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="foto_sekolah" class="form-label">School Photo</label>
                            <input type="file" class="form-control" id="foto_sekolah" name="foto_sekolah" 
                                   accept="image/*">
                            <?php if ($edit_study && $edit_study['foto_sekolah']): ?>
                                <small class="text-muted">Current: <?php echo htmlspecialchars($edit_study['foto_sekolah']); ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Description</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                  placeholder="Enter description about your study experience..."><?php echo $edit_study ? htmlspecialchars($edit_study['keterangan']) : ''; ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_study ? 'Update' : 'Save'; ?>
                        </button>
                        <?php if ($edit_study): ?>
                            <a href="index.php?page=studies_crud" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Studies Table -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> All Studies</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Institution</th>
                                <th>Level</th>
                                <th>Graduation Year</th>
                                <th>Photo</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($studies) > 0): ?>
                                <?php foreach ($studies as $study): ?>
                                    <tr>
                                        <td><?php echo $study['id']; ?></td>
                                        <td><?php echo htmlspecialchars($study['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($study['level_nama']); ?></td>
                                        <td><?php echo $study['tahun_lulus'] ? htmlspecialchars($study['tahun_lulus']) : 'N/A'; ?></td>
                                        <td>
                                            <?php if ($study['foto_sekolah']): ?>
                                                <img src="uploads/<?php echo htmlspecialchars($study['foto_sekolah']); ?>" 
                                                     alt="School Photo" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <span class="text-muted">No photo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="index.php?page=studies_crud&edit=<?php echo $study['id']; ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $study['id']; ?>">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="deleteModal<?php echo $study['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirm Delete</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete this study record?</p>
                                                    <p><strong><?php echo htmlspecialchars($study['nama']); ?></strong></p>
                                                    <p class="text-warning">
                                                        <i class="fas fa-exclamation-triangle"></i> 
                                                        This action cannot be undone!
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form method="POST" action="" class="d-inline">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $study['id']; ?>">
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
                                    <td colspan="6" class="text-center">No study records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        Total study records: <?php echo count($studies); ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
