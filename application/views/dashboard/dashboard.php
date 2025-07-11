<!-- User Dashboard -->
<div class="row">
    <!-- Assignment Statistics -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">My Assignment Statistics</h5>
            </div>
            <div class="card-body">
                <?php if (empty($assignment_counts)): ?>
                    <p class="text-muted">No assignments found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignment_counts as $count): ?>
                                    <tr>
                                        <td><?= $count['name'] ?></td>
                                        <td><?= $count['count'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Links -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="<?= base_url('user/documents') ?>" class="btn btn-primary btn-block">
                            <i class="fas fa-file-pdf"></i> My Documents
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="<?= base_url('user/profile') ?>" class="btn btn-info btn-block">
                            <i class="fas fa-user"></i> My Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- My Assignments -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">My Assignments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($assignments)): ?>
                    <p class="text-muted">No assignments found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Document</th>
                                    <th>Description</th>
                                    <th>Assigned</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignments as $assignment): ?>
                                    <tr>
                                        <td><?= $assignment['title'] ?></td>
                                        <td><?= $assignment['description'] ?></td>
                                        <td><?= date('M d, Y', strtotime($assignment['assigned_at'])) ?></td>
                                        <td>
                                            <?php
                                            $status_class = '';
                                            switch ($assignment['status_name']) {
                                                case 'pending':
                                                    $status_class = 'secondary';
                                                    break;
                                                case 'in_progress':
                                                    $status_class = 'primary';
                                                    break;
                                                case 'submitted':
                                                    $status_class = 'info';
                                                    break;
                                                case 'approved':
                                                    $status_class = 'success';
                                                    break;
                                                case 'declined':
                                                    $status_class = 'danger';
                                                    break;
                                                case 'needs_review':
                                                    $status_class = 'warning';
                                                    break;
                                                default:
                                                    $status_class = 'secondary';
                                            }
                                            ?>
                                            <span class="badge badge-<?= $status_class ?>"><?= $assignment['status_name'] ?></span>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('user/view_document/' . $assignment['id']) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <?php if ($assignment['status_name'] == 'in_progress'): ?>
                                                <a href="<?= base_url('user/work_document/' . $assignment['id']) ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> Work
                                                </a>
                                                <a href="<?= base_url('user/submit_document/' . $assignment['id']) ?>" class="btn btn-sm btn-success">
                                                    <i class="fas fa-check"></i> Submit
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
