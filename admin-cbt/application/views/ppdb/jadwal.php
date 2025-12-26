<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center">Jadwal</h1>
    </section>
    <section class="content">
        <div class="box box-warning">
            <div class="box-header">
                <h2 class="box-title">Pendaftaran</h2>
            </div>
            <div class="box-body">

                <table id="tablependaftaran" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Buka</th>
                            <th>Tanggal Tutup</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($pendaftaran as $pe) { ?>
                        <tr>
                            <td><?=$no++;?>.</td>
                            <td><?=$pe->dibuka;?></td>
                            <td><?=$pe->ditutup;?></td>
                            <td>
                                <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#editpendaftaran"><i class="fa fa-edit"></i> Edit</button>
                            </td>
                        </tr>
                        <div class="modal fade" id="editpendaftaran">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-list"></i> Edit Jadwal Pendaftaran</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="admin/act_ppdb_pendaftaran" method="POST">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="TanggalBuka">Tanggal Di Buka :</label>
                                                    <input type="text" id="tanggalbukapendaftaran" name="dibuka" class="form-control" value="<?=$pe->dibuka;?>" readonly required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="TanggalTutup">Tanggal Di Tutup :</label>
                                                    <input type="text" id="tanggaltutuppendaftaran" name="ditutup" class="form-control" value="<?=$pe->ditutup;?>" readonly required>
                                                </div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box box-warning">
            <div class="box-header">
                <h2 class="box-title">Pengumuman</h2>
            </div>
            <div class="box-body">

                <table id="tablepengumuman" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Buka</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($pengumuman as $pu) { ?>
                        <tr>
                            <td><?=$no++;?>.</td>
                            <td><?=$pu->dibuka;?></td>
                            <td>
                                <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#editpengumuman"><i class="fa fa-edit"></i> Edit</button>
                            </td>
                        </tr>
                        <div class="modal fade" id="editpengumuman">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-list"></i> Edit Jadwal Pengumuman</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="admin/act_ppdb_pengumuman" method="POST">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="TanggalBuka">Tanggal Di Buka :</label>
                                                    <input type="text" id="tanggalbukapengumuman" name="dibuka" class="form-control" value="<?=$pu->dibuka;?>" readonly required>
                                                </div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box box-warning">
            <div class="box-header">
                <h2 class="box-title">Daftar Ulang</h2>
            </div>
            <div class="box-body">

                <table id="tabledaftarulang" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Buka</th>
                            <th>Tanggal Tutup</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($daftarulang as $du) { ?>
                        <tr>
                            <td><?=$no++;?>.</td>
                            <td><?=$du->dibuka;?></td>
                            <td><?=$du->ditutup;?></td>
                            <td>
                                <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#editdaftarulang"><i class="fa fa-edit"></i> Edit</button>
                            </td>
                        </tr>
                        <div class="modal fade" id="editdaftarulang">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-list"></i> Edit Jadwal Daftar Ulang</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="admin/act_ppdb_daftarulang" method="POST">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="TanggalBuka">Tanggal Di Buka :</label>
                                                    <input type="text" id="tanggalbukadaftarulang" name="dibuka" class="form-control" value="<?=$du->dibuka;?>" readonly required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="TanggalTutup">Tanggal Di Tutup :</label>
                                                    <input type="text" id="tanggaltutupdaftarulang" name="ditutup" class="form-control" value="<?=$du->ditutup;?>" readonly required>
                                                </div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box box-warning">
            <div class="box-header">
                <h2 class="box-title">MPLS/Matsama</h2>
            </div>
            <div class="box-body">

                <table id="tablempls" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Buka</th>
                            <th>Tanggal Tutup</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($mpls as $mm) { ?>
                        <tr>
                            <td><?=$no++;?>.</td>
                            <td><?=$mm->dibuka;?></td>
                            <td><?=$mm->ditutup;?></td>
                            <td>
                                <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#editmpls"><i class="fa fa-edit"></i> Edit</button>
                            </td>
                        </tr>
                        <div class="modal fade" id="editmpls">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-list"></i> Edit Jadwal MPLS/Matsama</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="admin/act_ppdb_mpls" method="POST">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="TanggalBuka">Tanggal Di Buka :</label>
                                                    <input type="text" id="tanggalbukampls" name="dibuka" class="form-control" value="<?=$mm->dibuka;?>" readonly required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="TanggalTutup">Tanggal Di Tutup :</label>
                                                    <input type="text" id="tanggaltutupmpls" name="ditutup" class="form-control" value="<?=$mm->ditutup;?>" readonly required>
                                                </div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>

<script>
$(document).ready(function(){
    $('#tanggalbukapendaftaran').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tanggaltutuppendaftaran').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tanggalbukapengumuman').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tanggaltutuppengumuman').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tanggalbukampls').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tanggaltutupmpls').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tanggalbukadaftarulang').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tanggaltutupdaftarulang').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		ignoreReadonly: true
    });
    $('#tablependaftaran').DataTable();
    $('#tablepengumuman').DataTable();
    $('#tabledaftarulang').DataTable();
    $('#tablempls').DataTable();
});
</script>
<?php
if ($this->session->flashdata('pengumuman')) { ?>
<script>
    Swal.fire('Sukses!', 'Jadwal Berhasil Di Ubah', 'success'); 
</script>
<?php
}
?>

