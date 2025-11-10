<?php




?>


<div class="card shadow">
    <div class="card-body">
        <p class="mb-2"><strong>Tujuan Assesment<strong>
                    <p>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" checked>
                        <label class="form-check-label" for="exampleRadios1"> Sertifikasi </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" checked>
                        <label class="form-check-label" for="exampleRadios1"> Sertifikasi Ulang </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" checked>
                        <label class="form-check-label" for="exampleRadios1"> Pengakuan Kompetisi Terkini (PKT) </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" checked>
                        <label class="form-check-label" for="exampleRadios1"> Rekongnisi Pembelajaran Lampau </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" checked>
                        <label class="form-check-label" for="exampleRadios1"> Lainnya </label>
                    </div>

                    <div class="form-group mt-3">
                        <label for="bidang_pekerjaan" class="form-label">Pilih Assesor</label>
                        <select class="form-control" id="bidang_pekerjaan" name="bidang_pekerjaan">
                            <?php $optBidang = ['Guru', 'Teknologi Informasi', 'Kesehatan', 'Manufaktur', 'Keuangan', 'Pemerintahan', 'Lainnya']; ?>
                            <option value="" disabled <?= empty($rowUser['bidang_pekerjaan'] ?? '') ? 'selected' : '' ?>>Pilih Assesor</option>
                            <?php foreach ($optBidang as $b): ?>
                                <option value="<?= $b ?>" <?= (isset($rowUser['bidang_pekerjaan']) && strtolower($rowUser['bidang_pekerjaan']) === strtolower($b)) ? 'selected' : '' ?>><?= $b ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label for="customFile">Kelengkapan Pemohon</label>
                        <p class="mb-1" style="font-size: 11px;">Fotocopy Ijazah Terakhir</p>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                            <p style="font-size: 11px" class="text-danger mb-0">
                                *ext : .pdf, .jpeg, .jpg ( max 2mb )
                            </p>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label for="customFile">Kelengkapan Bukti Administratif</label>
                        <p class="mb-1" style="font-size: 11px;">Pas foto 3x4 latar belakang merah</p>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                            <p style="font-size: 11px" class="text-danger mb-0">
                                *ext : .pdf ( max 2mb )
                            </p>
                        </div>
                        <p class="mb-1" style="font-size: 11px;">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</p>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                            <p style="font-size: 11px" class="text-danger mb-0">
                                *ext : .pdf ( max 2mb )
                            </p>
                        </div>
                    </div>
                    <hr class="border border-dark border-2 opacity-75 my-3">
                    <p class="mb-2"><strong>Asesmen Mandiri</strong></p>
                    <form method="POST" action="https://lspmi.co.id/app/post-assessment-daftar" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="fML1Y9dRWO3L74xaDFJmq7jdPYDQ8m0XicoC96TR">
                        <div class="col-md-8 order-md-1" style="margin: auto;">
                            <input type="hidden" name="id_jadwal" value="1080">

                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2">
                                            <b> Check All kompetensi</b>
                                        </th>
                                        <th style="border: 1px solid black;" scope="col"><b><input type="checkbox" id="checkall" onchange="checkAll()"> K</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b><input type="checkbox" id="checkalltk" onchange="checkAllTk()"> BK</b></th>
                                        <th style="border: 1px solid black;" scope="col">
                                            <select class="form-select" id="select-all-bukti" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 1</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.001.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan Perangkat Komputer</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Menyalakan perangkat komputer dan mengamati proses aktifasi sistem (booting) hingga selesai</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Indikator penyalaan perangkat komputer dapat dilihat sesuai dengan petunjuk penggunaan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Proses proses aktivasi sistem operasi dapat dijalankan sesuai dengan petunjuk penggunaan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_1" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_1" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_1">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_1" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Menjalankan perangkat komputer</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Antar muka pengguna yang tersedia dapat dijalankan dengan peripheral yang tersedia sesuai dengan petunjuk penggunaan komputer.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Program aplikasi dijalankan sesuai dengan petunjuk penggunaan komputer.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_2" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_2" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_2">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_2" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Mematikan perangkat komputer</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Semua program aplikasi ditutup sesuai dengan petunjuk penggunaan komputer.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Antrian data dari atau menuju peripheral dipastikan sudah tidak ada lagi sesuai dengan petunjuk penggunaan komputer.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Tampilan yang muncul pada layar monitor diidentifikasi merupakan tampilan yang menandakan proses penghentian secara normal sesuai dengan petunjuk penggunaan komputer.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_3" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_3" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_3">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_3" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 2</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.002.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan sistem operasi</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mengenali perintah dan GUI windows/ menu/ikon (icon)/ kursor yang berasosiasi dengannya</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Perintah-perintah sederhana diidentifikasi sesuai dengan petunjuk penggunaan sistem operasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Obyek pengacu yang bersesuaian dengan perintah-perintah sistem dikenali sesuai dengan petunjuk penggunaan sistem operasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Fungsi-fungsi tombol-tombol minimize, maximize, restore dan close, digunakan pada perangkat komputer untuk mengelola aplikasi yang sedang berjalan sesuai dengan petunjuk penggunaan sistem operasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_4" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_4" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_4">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_4" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Mengelola folder, file dan control panel</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Folder dan file dikelola sesuai dengan petunjuk penggunaan sistem operasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Informasi dan atribut tentang folder seperti nama, ukuran, hak akses ditampilkan sesuai dengan petunjuk penggunaan sistem operasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Atribut suatu folder/file diubah sesuai dengan petunjuk penggunaan sistem operasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.4. </td>
                                                        <td>Pengaturan sederhana dilakukan sesuai dengan petunjuk penggunaan sistem operasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_5" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_5" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_5">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_5" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 3</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.003.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan peralatan peripheral</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mempersiapkan peralatan peripheral</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Peralatan sudah disambung ke perangkat komputer menggunakan jenis koneksi yang tersedia</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Peralatan peripheral dinyalakan sesuai petunjuk penggunaan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Pengaturan peralatan dilakukan sesuai dengan petunjuk penggunaan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.4. </td>
                                                        <td>Peralatan diaktifkan melalui perangkat lunak (peripheral driver) yang digunakan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_6" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_6" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_6">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_6" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Menggunakan printer</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Media cetak dipasang pada printer.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Fitur dasar pencetakan dipilih melalui aplikasi yang digunakan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Proses pencetakan dilakukan dengan melalui aplikasi yang sesuai.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_7" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_7" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_7">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_7" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Menggunakan scanner</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Dokumen diletakan di scanner sesuai dengan petunjuk penggunaan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Fitur dasar pemindaian dipilih sesuai dengan kebutuhan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Proses pemindaian dilakukan dengan melalui aplikasi yang sesuai.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.4. </td>
                                                        <td>Hasil pemindaian disimpan sesuai dengan kebutuhan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_8" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_8" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_8">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_8" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>4.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 4. Mematikan peralatan</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.1. </td>
                                                        <td>Semua kondisi/setting peralatan sudah dikembalikan ke pengaturan awal (default) sesuai dengan petunjuk penggunaan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.2. </td>
                                                        <td>Peralatan dimatikan dengan mengikuti petunjuk penggunaan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_9" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_9" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_9">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_9" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 4</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.006.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan perangkat lunak presentasi - tingkat dasar</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mempersiapkan perangkat lunak presentasi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Perangkat lunak presentasi dipastikan telah terinstalasi dan dapat berjalan normal.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Petunjuk penggunaan perangkat lunak Presentasi sudah disediakan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Perangkat komputer sudah dinyalakan, dengan sistem operasi dan persyaratan sesuai dengan manual instalasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.4. </td>
                                                        <td>Perangkat lunak presentasi dijalankan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_10" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_10" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_10">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_10" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Membuat file presentasi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Menu-menu yang tersediakan beserta shortcutnya dikenali.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Fitur-fitur pengelolaan file presentasi dapat digunakan, seperti: create/new, save, open, save as, insert, edit dan delete.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>File presentasi dapat disimpan dengan berbagai format standar.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_11" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_11" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_11">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_11" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Melakukan editing sederhana</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Fitur-fitur editing sederhana digunakan untuk mengolah file presentasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Fitur-fitur lay-out (tata letak) diaplikasikan untuk file presentasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Fitur-fitur isian berulang di-setting, seperti: header, footer, page numbering.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_12" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_12" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_12">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_12" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>4.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 4. Menggunakan template presentasi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.1. </td>
                                                        <td>Template yang sudah tersedia dapat dipilih sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.2. </td>
                                                        <td>Paragraph styles digunakan sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.3. </td>
                                                        <td>Font styles dipilih sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.4. </td>
                                                        <td>Styles dimodifikasi sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_13" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_13" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_13">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_13" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>5.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 5. Menggunakan gambar untuk presentasi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.1. </td>
                                                        <td>Obyek gambar pada dokumen dibuat berdasarkan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.2. </td>
                                                        <td>Obyek gambar dipilih sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.3. </td>
                                                        <td>Obyek gambar diatur sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.4. </td>
                                                        <td>Obyek gambar dihapus sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.5. </td>
                                                        <td>Gambar dari file dapat dimasukkan sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.6. </td>
                                                        <td>Posisi obyek gambar dalam dokumen dipindah sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_14" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_14" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_14">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_14" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>6.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 6. Mencetak file presentasi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.1. </td>
                                                        <td>File presentasi dicetak sebagai slide dengan berbagai ukuran serta parameter pencetakan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.2. </td>
                                                        <td>Fitur-fitur dasar pencetakan dapat digunakan, seperti: page setup, printer setup, print preview.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_15" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_15" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_15">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_15" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>7.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 7. Menjalankan presentasi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>7.1. </td>
                                                        <td>File presentasi dijalankan secara slide show.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>7.2. </td>
                                                        <td>Navigasi dilakukan dari satu slide ke slide lain.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_16" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_16" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_16">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_16" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 5</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.007.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan penelusur situs web (web browser)</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mempersiapkan perangkat lunak penelusur situs web</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Ikon dan/atau shortcut link penelusur situs web pada layar perangkat komputer dikenali sesuai dengan user manual.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Penelusur situs web dijalankan dengan mengklik Ikon pada layar dan tampilan muncul pada layar.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Menu dan perintah shortcut penelusur situs web dikenali sesuai dengan user manual.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_17" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_17" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_17">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_17" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Mengakses internet melalui URL (Uniform Resource Locator)</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Pranala (hyperlink) pada situs internet dijelajahi sesuai URL yang tersedia.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Halaman situs web hasil penelusuran (browsing) disimpan pada media penyimpanan sesuai lokasi penyimpanan yang tersedia.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Halaman situs web hasil penelusuran (browsing) dicetak ke printer.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.4. </td>
                                                        <td>Berkas pada halaman situs web di unduh sesuai dengan petunjuk situs.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_18" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_18" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_18">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_18" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Memanfaatkan mesin pencari informasi di internet (search engine)</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Penelusuran dengan mempergunakan kata kunci dilakukan sesuai dengan topik yang tersedia.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Penelusuran dengan mempergunakan search operator dilakukan sesuai dengan topik yang tersedia</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_19" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_19" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_19">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_19" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>4.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 4. Menggunakan markah buku (bookmark)</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.1. </td>
                                                        <td>URL situs web disimpan pada bookmark sesuai lokasi bookmark yang telah ada.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.2. </td>
                                                        <td>Bookmark dapat dikelola, seperti dengan menambahkan folder dan mengatur isi dari tiap folder.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.3. </td>
                                                        <td>Situs web diakses dengan mempergunakan alamat yang terdapat pada bookmark</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_20" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_20" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_20">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_20" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 6</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.008.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan perangkat lunak pengakses surat elektronik (e-mail client)</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mempersiapkan perangkat lunak pengakses surel</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Ikon dan/atau shortcut link pengakses surel pada layar perangkat komputer dikenali sesuai manual penggunaan (user manual).</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Menu dan perintah shortcut pengakses surel dikenali sesuai petunjuk penggunaan (user manual).</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Akun surel dan password pada pengakses surel dikonfigurasi sesuai server surel dan akun yang tersedia.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_21" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_21" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_21">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_21" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Membaca surel</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Surel diambil dari server surel yang tersedia.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Surel dibaca berdasarkan nama pengirim dan subyek.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Berkas lampiran surel dibaca sesuai program/piranti lunak pembuka lampiran.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_22" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_22" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_22">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_22" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Membuat surel</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Surel dibuat sesuai dengan alamat tujuan dan subjek.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Surel baru diteruskan (forward) ke beberapa tujuan sesuai alamat tujuan surel yang sesuai.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Surel baru dibalas (reply) ke beberapa tujuan sesuai alamat tujuan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_23" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_23" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_23">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_23" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>4.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 4. Melakukan pengorganisasian surel</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.1. </td>
                                                        <td>Surel dikenali berdasarkan Atribut Surel.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.2. </td>
                                                        <td>Folder dibuat sesuai pengelompokan surel yang sesuai.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.3. </td>
                                                        <td>Surel dikelompokkan ke dalam folderfolder berdasarkan pengelompokan yang sesuai.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.4. </td>
                                                        <td>Surel disaring berdasarkan paramaternya masuk secara otomatis ke folder yang telah ada</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_24" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_24" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_24">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_24" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 7</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.010.1</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan aplikasi media sosial</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Memilih media sosial</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Kebutuhan media sosial diidentifikasi sebagai dasar kegiatan berikutnya.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Jenis Data yang akan digunakan dipilih sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Aplikasi media sosial dipilih sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_25" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_25" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_25">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_25" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Mengelola akun (account) di media sosial</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Akun pada aplikasi dibuat sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Jejaring Sosial dipelihara sesuai tujuan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Tools dikelola sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_26" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_26" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_26">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_26" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Mengirim informasi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Konten informasi diperiksa sesuai dengan kriteria pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Target Penerima ditentukan sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Informasi di kirim sesuai dengan tujuan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_27" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_27" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_27">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_27" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 8</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.011.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan perangkat lunak pengolah kata – tingkat lanjut</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Menggunakan template pengolah kata</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Template dokumen yang sudah tersedia pada aplikasi pengolah kata dipilih sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Template dokumen baru dibuat sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Template dokumen dimodifikasi sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_28" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_28" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_28">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_28" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Membuat mail merge</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Perbedaan antara dokumen surat dan dokumen data dapat diketahui oleh pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Dokumen data dikelola sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Dokumen surat dibuat sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.4. </td>
                                                        <td>Fungsi mail merge digunakan sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_29" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_29" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_29">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_29" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Membuat style and themes</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Teks yang ingin diformat dipilih sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Menu style dipilih sesuai dengan keinginan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Style dimodifikasi sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_30" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_30" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_30">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_30" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>4.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 4. Membuat daftar isi otomatis</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.1. </td>
                                                        <td>Judul daftar isi dituliskan sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.2. </td>
                                                        <td>Kalimat dimasukan sesuai heading.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.3. </td>
                                                        <td>Kalimat diubah sesuai heading.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.4. </td>
                                                        <td>Dokumen awal dan akhir dibuat berdasarkan jenis penomoran.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_31" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_31" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_31">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_31" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>5.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 5. Membuat format kolom</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.1. </td>
                                                        <td>Jumlah kolom dipilih sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.2. </td>
                                                        <td>Modifikasi awal dan akhir kolom dibuat.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_32" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_32" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_32">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_32" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>6.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 6. Membuat referensi dokumen</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.1. </td>
                                                        <td>Indeks footnote dimasukan sesuai dengan posisi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.2. </td>
                                                        <td>Keterangn footnote dituliskan sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.3. </td>
                                                        <td>Indeks sitasi dimasukan sesuai posisi dokumen.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.4. </td>
                                                        <td>Keterangan pustaka ditambahkan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_33" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_33" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_33">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_33" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>7.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 7. Mengelola objek</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>7.1. </td>
                                                        <td>Jenis objek ditentukan sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>7.2. </td>
                                                        <td>Objek dikelola sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_34" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_34" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_34">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_34" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>8.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 8. Melacak dokumen</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>8.1. </td>
                                                        <td>Dokumen original disiapkan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>8.2. </td>
                                                        <td>Dokumen original disiapkan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_35" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_35" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_35">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_35" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 9</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.012.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Menggunakan perangkat lunak lembar kerja – tingkat lanjut</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mengidentifikasi cell yang akan diolah</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Cell dan cell range dipilih sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Kesalahan pemilihan cell dan cell range diperbaiki sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_36" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_36" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_36">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_36" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Menggunakan formula pada lembar kerja</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Fungsi formula diimplementasikan sesuai dengan kriteria.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Formula yang salah (error) diperbaiki sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_37" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_37" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_37">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_37" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Menggunakan fungsi</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Fungsi-fungsi built-in yang tersedia pada aplikasi lembar sebar diidentifikasi sesuai dengan kebutuhan fungsi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Sintak fungsi diidentifikasi sesuai dengan fungsi yang digunakan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Fungsi-fungsi tertentu diaplikasikan sesuai dengan fungsi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.4. </td>
                                                        <td>Kesalahan penulisan sintak diperbaiki sesuai dengan ketentuan penulisan sintak.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_38" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_38" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_38">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_38" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>4.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 4. Menggunakan filter</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.1. </td>
                                                        <td>Langkah-langkah pengurutan data (sorting) diidentifikasi sesuai dengan kaidahnya.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.2. </td>
                                                        <td>Pengurutan data dilakukan sesuai dengan sasaran pengurutan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.3. </td>
                                                        <td>Filter diaplikasikan sesuai dengan target data yang digunakan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.4. </td>
                                                        <td>Auto filter diaplikasikan sesuai dengan kebutuhan pengelompokan data.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_39" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_39" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_39">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_39" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>5.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 5. Menggunakan grafik (chart )</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.1. </td>
                                                        <td>Jenis-jenis grafik/chart diidentifikasi sesuai dengan formatnya masing-masing.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.2. </td>
                                                        <td>Grafik diimplementasikan dalam spreadsheet sesuai dengan data.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.3. </td>
                                                        <td>Objek dalam grafik diatur sesuai dengan parameter yang diinginkan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.4. </td>
                                                        <td>Sumber data diubah sesuai kebutuhan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>5.5. </td>
                                                        <td>Paramater chart ditambahkan sesuai kebutuhan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_40" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_40" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_40">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_40" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>6.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 6. Mengintegrasikan berkas spreadsheet</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.1. </td>
                                                        <td>Fitur ekspor diimplementasikan sesuai format fitur tersebut.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.2. </td>
                                                        <td>Fitur import/insert diimplementasikan sesuai format fitur tersebut</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>6.3. </td>
                                                        <td>Berkas atau sheet lainnya diintegrasikan sesuai dengan kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_41" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_41" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_41">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_41" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 10</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.014.1</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Melakukan pemasukan data</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mempersiapkan data yang akan dimasukkan</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Perlakuan Persiapan Data sesuai dengan aplikasi yang digunakan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Jumlah data diperiksa kelengkapannya sesuai dengan borang.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Jenis data pada tiap isian diperiksa sesuai dengan borang.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_42" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_42" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_42">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_42" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Memasukkan data dengan perangkat komputer</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Data dimasukkan dengan menggunakan aplikasi komputer sesuai dengan yang ditentukan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Data disimpan pada aplikasi sesuai dengan lokasi penyimpanan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Data yang wajib dimasukkan secara lengkap sesuai dengan aplikasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.4. </td>
                                                        <td>Dokumen fisik dipindai menjadi format elektronis sesuai dengan dokumen fisik aslinya.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.5. </td>
                                                        <td>Pekerjaan pemasukan data dicatat pada logbook secara lengkap sesuai dengan standar pada organisasi tersebut.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_43" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_43" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_43">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_43" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Meng-import data dari sumber elektronis</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Jenis file diidentifikasi dengan tepat sesuai aplikasi yang dapat membacanya.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Jenis file dapat disimpan dengan tepat sesuai dengan aplikasi yang akan menggunakannya.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Berkas yang di-import dibaca ke program sesuai dengan berkas aslinya.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.4. </td>
                                                        <td>Pekerjaan pengimportan data dicatat pada logbook secara lengkap sesuai dengan standar pada organisasi tersebut.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_44" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_44" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_44">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_44" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" rowspan="2"><b>Unit Kompetensi 11</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>J.63OPR00.016.2</b></th>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid black;" scope="col"><b>:</b></th>
                                        <th style="border: 1px solid black;" scope="col"><b>Mengidentifikasi aspek keamanan informasi pengguna</b></th>
                                    </tr>
                                </thead>
                            </table>
                            <table style="border: 1px solid black; border-collapse: separate;" class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col" colspan="2"><b>Dapatkah Saya?</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>K</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>BK</b></th>
                                        <th style="border: 1px solid black; vertical-align : middle;text-align:center;" scope="col"><b>Bukti</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>1.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 1. Mengidentifikasi ancaman keamanan informasi pengguna</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.1. </td>
                                                        <td>Ancaman-ancaman keamanan informasi diklasifikasi sesuai dengan sumber ancaman keamanan informasi bagi pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.2. </td>
                                                        <td>Ancaman-ancaman keamanan informasi diklasifikasikan sesuai dengan target ancaman keamanan informasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.3. </td>
                                                        <td>Jenis serangan keamanan informasi melalui jaringan didentifikasi sesuai dengan jenis malware.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>1.4. </td>
                                                        <td>Jenis serangan keamanan informasi melalui social engineering didentifikasi sesuai dengan lingkungan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_45" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_45" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_45">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_45" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>2.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 2. Mengidentifikasi aspek confidentiality</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.1. </td>
                                                        <td>Data dan dokumen diklasifikasi sesuai tingkat keterbukaan informasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.2. </td>
                                                        <td>Data dan dokumen disimpan sesuai dengan tingkat keterbukaan informasinya.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.3. </td>
                                                        <td>Informasi pribadi digunakan sesuai dengan kebutuhan personal organisasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.4. </td>
                                                        <td>Proses Autentikasi dilaksanakan secara benar sesuai dengan sistem pada organisasi tersebut.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>2.5. </td>
                                                        <td>Teknologi enkripsi digunakan sesuai dengan kerahasiaan informasi.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_46" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_46" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_46">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_46" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>3.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 3. Mengidentifikasi aspek integrity</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.1. </td>
                                                        <td>Akses kontrol diikuti sesuai dengan keperluan system.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.2. </td>
                                                        <td>Meta data digunakan untuk menjamin integritas data sesuai dengan sumber data asli.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>3.3. </td>
                                                        <td>Informasi yang bertentangan diperiksa dan kebutuhan yang tepat ditetapkan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_47" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_47" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_47">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_47" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"><b>4.</b></td>
                                        <td style="border: 1px solid black;"><b>Elemen: 4. Mengidentifikasi aspek availability</b></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid black;"></td>
                                        <td style="border: 1px solid black;">
                                            Kriteria Unjuk Kerja : <br>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.1. </td>
                                                        <td>Data dan software yang perlu di backup diidentifikasi sesuai dengan tingkat kekritisan data dan software bagi pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.2. </td>
                                                        <td>Kapasitas dan media backup dikalkulasi sesuai kebutuhan pengguna.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.3. </td>
                                                        <td>Prosedur backup ke media backup dilakukan sesuai dengan schedule.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>4.4. </td>
                                                        <td>Prosedur restorasi dari media backup dilakukan sesuai dengan kebutuhan.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_48" value="K" class="inpkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <input type="radio" name="apl_02_mandiri_48" value="BK" class="nonkompeten">
                                        </td>
                                        <td style="border: 1px solid black; vertical-align : middle;text-align:center;">
                                            <!--<input type="file" name="apl_02_mandiri_bukti_48">-->
                                            <select class="form-select apl-02-mandiri-bukti" name="apl_02_mandiri_bukti_48" aria-label="Default select example">
                                                <option selected="">Open this select menu</option>
                                                <option value="Fotocopy Ijazah Terakhir">Fotocopy Ijazah Terakhir</option>
                                                <option value="Pas foto 3x4 latar belakang merah">Pas foto 3x4 latar belakang merah</option>
                                                <option value="Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)">Kartu Tanda Penduduk (KTP)/Kartu Keluarga (KK)</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr class="mb-4" style="height:5px;">
                            <div class="mb-3">
                                <div class="text-left">
                                    <h4>Bukti yang Akan Dikumpulkan</h4>
                                </div>
                                <input type="radio" name="apl_03_bukti" value="verif_port" onchange="filterBukti('tl')"> TL : Verifikasi Portofolio <br>
                                <input type="radio" name="apl_03_bukti" value="obser_lgs" onchange="filterBukti('t')"> L : Observasi Langsung
                                <hr class="mb-4" style="height:2px;">
                                <div class="bukti_tulis"><input type="radio" name="apl_03_bukti_detail" value="wawancara"> T : Hasil Wawancara </div>
                                <div class="bukti_nontulis"><input type="radio" name="apl_03_bukti_detail" value="tes_tulis"> T : Hasil Tes Tulis </div>
                                <div class="bukti_nontulis"><input type="radio" name="apl_03_bukti_detail" value="tes_lisan"> T : Hasil Tes Lisan </div>
                            </div>
                            <hr class="mb-4" style="height:5px;">
                            <div class="mb-3">
                                <div class="text-left">
                                    <h4>Pernyataan Peserta</h4>
                                </div>
                                <input type="checkbox" name="apl_03_telah_dijelaskan"> Saya menyatakan bahwa saya sudah Mendapatkan Penjelasan Hak dan Prosedur Banding Oleh Asesor <br>
                                <input type="checkbox" name="apl_03_setuju_informasi"> Saya setuju mengikuti asesmen dengan pemahaman bahwa informasi yang dikumpulkan hanya digunakan untuk pengembangan profesional dan hanya dapat diakses oleh orang tertentu saja.
                            </div>
                            <!--<button class="btn btn-primary btn-lg btn-block float-end" type="submit" value="Submit"><i class="fas fa-paper-plane fa-fw"></i> Submit</button>-->
                            <button id="submitBtn" class="btn btn-primary btn-sm btn-lg btn-block float-end" type="submit" value="Submit" disabled="">
                                <i class="fas fa-paper-plane fa-fw"></i> Submit
                            </button>
                            <small id="formStatus" class="d-block mt-2 text-danger">Lengkapi semua field wajib (105 belum lengkap).</small>


                            <script>
                                function validateFileSize(input) {
                                    const maxSize = 2 * 1024 * 1024; // 2MB dalam bytes
                                    if (input.files[0].size > maxSize) {
                                        alert("Ukuran file melebihi 2MB. Silakan unggah file yang lebih kecil.");
                                        input.value = ""; // Reset input file
                                    }
                                }

                                function checkAll() {
                                    var li = document.querySelectorAll('.inpkompeten');
                                    li.forEach(function(element, index) {
                                        element.checked = document.getElementById('checkall').checked;
                                    });
                                }

                                function checkAllTk() {
                                    var li = document.querySelectorAll('.nonkompeten');
                                    li.forEach(function(element, index) {
                                        element.checked = document.getElementById('checkalltk').checked;
                                    });
                                }

                                document.getElementById('select-all-bukti').addEventListener('change', function() {
                                    // Ambil nilai yang dipilih dari select-all-bukti
                                    var selectedValue = this.value;

                                    // Ambil semua dropdown apl_02_mandiri_bukti
                                    var allBuktiSelects = document.querySelectorAll('.apl-02-mandiri-bukti');

                                    // Setiap dropdown apl_02_mandiri_bukti ke nilai yang dipilih
                                    allBuktiSelects.forEach(function(select) {
                                        select.value = selectedValue;
                                    });
                                });


                                function filterBukti(type) {
                                    if (type == 'tl') {
                                        var a = document.querySelectorAll('.bukti_tulis');
                                        a.forEach(function(element, index) {
                                            element.style.display = 'block';
                                        });
                                        var b = document.querySelectorAll('.bukti_nontulis');
                                        b.forEach(function(element, index) {
                                            element.checked = false;
                                            element.style.display = 'none';
                                        });
                                    } else {
                                        var a = document.querySelectorAll('.bukti_tulis');
                                        a.forEach(function(element, index) {
                                            element.checked = false;
                                            element.style.display = 'none';
                                        });
                                        var b = document.querySelectorAll('.bukti_nontulis');
                                        b.forEach(function(element, index) {
                                            element.style.display = 'block';
                                        });
                                    }
                                }

                                var fileInputs = document.querySelectorAll('.kelengkapan_pemohon');

                                fileInputs.forEach(function(input) {
                                    input.addEventListener('change', function() {
                                        var file = this.files[0];
                                        var errorMessage = this.nextElementSibling.nextElementSibling; // Mengambil elemen span error message

                                        // Reset error message
                                        errorMessage.style.display = 'none';
                                        errorMessage.textContent = '';

                                        // Check if file is selected
                                        if (file) {
                                            // Check file size (2MB = 2 * 1024 * 1024 bytes)
                                            if (file.size > 2 * 1024 * 1024) {
                                                alert('Ukuran file melebihi 2MB. Silakan unggah file yang lebih kecil.'); // Pop-up alert
                                                this.value = ''; // Clear the input
                                            }
                                        }
                                    });
                                });

                                document.addEventListener('DOMContentLoaded', function() {
                                    const submitBtn = document.getElementById('submitBtn');
                                    const statusEl = document.getElementById('formStatus');

                                    function isRadioGroupChecked(name) {
                                        return !!document.querySelector(`input[name="${name}"]:checked`);
                                    }

                                    function validateAll() {
                                        let errors = [];

                                        // 1) Tujuan asesmen
                                        if (!isRadioGroupChecked('apl_01_tujuan_assessment')) {
                                            errors.push('Tujuan Asesmen');
                                        }

                                        // 2) Pilih asesor
                                        const asesor = document.querySelector('select[name="peserta_asesor"]');
                                        if (!asesor || !asesor.value) {
                                            errors.push('Pilih Asesor');
                                        }

                                        // 3) Semua file kelengkapan (pemohon + bukti administratif)
                                        const allFiles = Array.from(document.querySelectorAll('input[type="file"][name^="apl_01_kelengkapan_"]'));
                                        allFiles.forEach((inp) => {
                                            if (!inp.files || inp.files.length === 0) {
                                                errors.push('Kelengkapan berkas belum diunggah');
                                            }
                                        });

                                        // 4) Asesmen Mandiri: setiap elemen harus pilih K atau BK
                                        const mandiriRadios = Array.from(document.querySelectorAll('input[type="radio"][name^="apl_02_mandiri_"]'));
                                        const groupNames = [...new Set(mandiriRadios.map((i) => i.name))];
                                        groupNames.forEach((n) => {
                                            if (!isRadioGroupChecked(n)) {
                                                errors.push('Asesmen Mandiri (K/BK) ada yang belum dipilih');
                                            }
                                        });

                                        // 5) Asesmen Mandiri: setiap elemen harus pilih "Bukti"
                                        const buktiSelects = document.querySelectorAll('select.apl-02-mandiri-bukti');
                                        buktiSelects.forEach((sel) => {
                                            // placeholder ada di index 0 ("Open this select menu")
                                            if (sel.selectedIndex <= 0) {
                                                errors.push('Bukti elemen belum dipilih');
                                            }
                                        });

                                        // 6) Bukti yang akan dikumpulkan (jenis & detail)
                                        if (!isRadioGroupChecked('apl_03_bukti')) {
                                            errors.push('Jenis bukti yang akan dikumpulkan');
                                        }
                                        if (!isRadioGroupChecked('apl_03_bukti_detail')) {
                                            errors.push('Detail bukti');
                                        }

                                        // 7) Pernyataan peserta (kedua checkbox wajib)
                                        const c1 = document.querySelector('input[name="apl_03_telah_dijelaskan"]');
                                        const c2 = document.querySelector('input[name="apl_03_setuju_informasi"]');
                                        if (!c1 || !c1.checked) errors.push('Pernyataan: Hak & Prosedur Banding');
                                        if (!c2 || !c2.checked) errors.push('Pernyataan: Persetujuan Informasi');

                                        // Aktif/Nonaktif tombol + status teks
                                        submitBtn.disabled = errors.length > 0;
                                        if (statusEl) {
                                            if (errors.length > 0) {
                                                statusEl.textContent = `Lengkapi semua field wajib (${errors.length} belum lengkap).`;
                                                statusEl.classList.remove('text-success');
                                                statusEl.classList.add('text-danger');
                                            } else {
                                                statusEl.textContent = 'Semua field sudah lengkap. Siap dikirim.';
                                                statusEl.classList.remove('text-danger');
                                                statusEl.classList.add('text-success');
                                            }
                                        }
                                    }

                                    // Re-evaluasi setiap ada perubahan apa pun
                                    document.querySelectorAll('input, select').forEach((el) => {
                                        el.addEventListener('change', validateAll);
                                        el.addEventListener('input', validateAll);
                                    });

                                    // Cek awal saat halaman selesai dimuat
                                    validateAll();
                                });
                            </script>
                        </div>
                    </form>
    </div>
</div>