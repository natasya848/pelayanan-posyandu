<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Nomor</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Created By</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($user->nama) ?></td>
                        <td><?= esc($user->email) ?></td>
                        <td><?= esc($user->no_hp) ?></td>
                        <td>
                            <?php 
                                switch ($user->role) {
                                    case 'Admin':
                                        echo '<span class="badge bg-warning">Admin</span>';
                                        break;
                                    case 'Petugas':
                                        echo '<span class="badge bg-danger">Petugas</span>';
                                        break;
                                    default:
                                        echo '<span class="badge bg-primary">Masyarakat</span>';
                                        break;
                                }
                            ?>
                        </td>
                        <td><?= esc($user->created_at) ?></td>
                        <td><?= esc($creator->nama ?? '-') ?></td>
                        <td><?= esc($user->updated_at ?? '-') ?></td>
                        <td><?= esc($user->updated_by ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
            <a href="<?= base_url('user') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

