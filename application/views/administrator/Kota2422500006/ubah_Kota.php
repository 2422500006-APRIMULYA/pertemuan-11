<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Starter Page</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Starter Page</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Ubah Kota</h5>
                            <p class="card-text">
                                <form method="post" action="<?= base_url('administrator/Kota2422500006/ubah/' . $Kota2422500006['id_kota006']) ?>">
                                    <div class="mb-3">
                                        <label for="nama_kota006" class="form-label">Nama Kota</label>
                                        <input type="text" class="form-control" name="nama_kota006" id="nama_kota006" value="<?= $Kota2422500006['nama_kota006'] ?>" required>
                                        <?= form_error('nama_kota006', '<small class="text-danger">', '</small>') ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="jenis_kota006" class="form-label">Jenis Kota</label>
                                        <select name="jenis_kota006" id="jenis_kota006" class="form-control" required>
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="Kota" <?= $Kota2422500006['jenis_kota006'] == 'Kota' ? 'selected' : '' ?>>Kota</option>
                                            <option value="Kabupaten" <?= $Kota2422500006['jenis_kota006'] == 'Kabupaten' ? 'selected' : '' ?>>Kabupaten</option>
                                        </select>
                                        <?= form_error('jenis_kota006', '<small class="text-danger">', '</small>') ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="provinsi006" class="form-label">Provinsi</label>
                                        <input type="text" class="form-control" name="provinsi006" id="provinsi006" value="<?= $Kota2422500006['provinsi006'] ?>" required>
                                        <?= form_error('provinsi006', '<small class="text-danger">', '</small>') ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="status006" class="form-label">Status</label>
                                        <select name="status006" id="status006" class="form-control" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Aktif" <?= $Kota2422500006['status006'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                            <option value="Tidak Aktif" <?= $Kota2422500006['status006'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                                        </select>
                                        <?= form_error('status006', '<small class="text-danger">', '</small>') ?>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Ubah</button>
                                    <a href="<?= base_url('administrator/Kota2422500006') ?>" class="btn btn-danger">Kembali</a>
                                </form>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>