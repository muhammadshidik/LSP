<?php

include 'admin/controller/koneksi.php';

?>







<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h4 class="text-center my-3">LIST ASSESMENT YANG SAYA IKUTI</h4>
        </div>
        <div class="card-body">
            <div id="zero_config_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer">
                <div class="toolbar">
                    <form class="form">
                        <div class="form-row">
                            <div class="form-group col-auto mr-auto">
                                <label class="my-1 mr-2 sr-only" for="inlineFormCustomSelectPref1">Show</label>
                                <select class="custom-select mr-sm-2" id="inlineFormCustomSelectPref1">
                                    <option value="">...</option>
                                    <option value="1">12</option>
                                    <option value="2" selected>32</option>
                                    <option value="3">64</option>
                                    <option value="3">128</option>
                                </select>
                            </div>
                            <div class="form-group col-auto">
                                <label for="search" class="sr-only">Search</label>
                                <input type="text" class="form-control" id="search1" value="" placeholder="Search">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <table id="zero_config" class="table table-borderless table-hover mt-3 datatable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jadwal</th>
                                    <th>TUK</th>
                                    <th>Pembiayaan</th>
                                    <th>Tanggal Ujian</th>
                                    <th>Lokasi Ujian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;

                                // Query data assessment
                                $query = "SELECT * FROM assessment ORDER BY id DESC";
                                $result = mysqli_query($config, $query);

                                // Tampilkan data jika ada
                                if (mysqli_num_rows($result) > 0):
                                    while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $row['nama_jadwal'] ?></td>
                                            <td><?= $row['tuk'] ?></td>
                                            <td><?= $row['pembiayaan'] ?></td>
                                            <td><?= date('d-m-Y', strtotime($row['tanggal_ujian'])) ?></td>
                                            <td><?= $row['lokasi_ujian'] ?></td>
                                            <td>
                                                <button class="btn btn-primary btn-sm mb-1"><a
                                                        href="?page=List-assesment-diikuti/assesment-diikuti-detail&detail=<?= $row['id']; ?>"
                                                        style="color:white;"><i class="fe fe-clipboard fe-16"></i>
                                                        Detail</a></button>

                                                <button class="btn btn-info btn-sm mb-1"><a
                                                        href="https://lspmi.co.id/app/assessment-daftar-update/18248"
                                                        style="color:white;"><i class="fe fe-edit fe-16"></i> Data
                                                        Pendaftaran</a></button>

                                                <button class="btn btn-warning btn-sm mb-1"><a
                                                        href="?page=List-assesment-diikuti/umpan-balik-user&feedback=<?= $row['id']; ?>"
                                                        style="color:white;"><i class="fe fe-share fe-16"></i> Data
                                                        Feedback</a></button>

                                                <!-- modal download  -->
                                                <button type="button" class="btn btn-secondary btn-sm mb-1 download-btn"
                                                    data-toggle="modal" data-target="#downloadScema"> <i
                                                        class="fe fe-download fe-16"></i>Download Soal Skema </button>

                                                <!-- modal Upload  -->
                                                <button type="button" class="btn btn-secondary btn-sm mb-1 upload-btn"
                                                    data-toggle="modal" data-target="#uploadScema"><i
                                                        class="fe fe-upload fe-16"></i> Upload Jawaban Skema </button>
                                            </td>
                                        </tr>
                                    <?php endwhile;
                                else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Data Assessment Tidak Ditemukan.</td>
                                    </tr>
                                <?php endif; ?>


                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-5">
                        <div class="dataTables_info" id="zero_config_info" role="status" aria-live="polite">Showing 1 to
                            1 of 1 entries</div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="dataTables_paginate paging_simple_numbers" id="zero_config_paginate">
                            <ul class="pagination">
                                <li class="paginate_button page-item previous disabled" id="zero_config_previous"><a
                                        href="#" aria-controls="zero_config" data-dt-idx="0" tabindex="0"
                                        class="page-link">Previous</a></li>
                                <li class="paginate_button page-item active"><a href="#" aria-controls="zero_config"
                                        data-dt-idx="1" tabindex="0" class="page-link">1</a></li>
                                <li class="paginate_button page-item next disabled" id="zero_config_next"><a href="#"
                                        aria-controls="zero_config" data-dt-idx="2" tabindex="0"
                                        class="page-link">Next</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal dokumen soal skema -->
<div class="modal fade" id="downloadScema" tabindex="-1" role="dialog" aria-labelledby="verticalModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="verticalModalTitle">Dokumen Download Skema</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container mt-2">
                    <h5 class="text-center mb-4">Dokumen Soal Skema</h5>
                    <div id="dokumenList" class="list-group">
                        <!-- Daftar dokumen akan diisi oleh JavaScript -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn mb-2 btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- modal download skema -->

<div class="modal fade" id="uploadScema" tabindex="-1" role="dialog" aria-labelledby="verticalModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="verticalModalTitle">Upload Jawaban Skema</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container mt-2">
                    <h5 class="text-center mb-4">Dokumen Jawaban Skema</h5>
                    <div id="dokumenListUpload" class="list-group">
                        <!-- Daftar dokumen akan diisi oleh JavaScript -->
                    </div>
                    <div class="mt-4">
                        <h5 class="text-center mb-4">Dokumen Yang di Unggah User</h5>
                        <div id="userUploadedDokumenList" class="list-group">
                            <!-- Daftar dokumen akan diisi oleh JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn mb-2 btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
</div>