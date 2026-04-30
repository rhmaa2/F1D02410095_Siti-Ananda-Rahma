<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkinTep</title>

    <link rel="stylesheet" href="/SkinTep/style.css">
    </head>

    <body>
        <header>
            <nav>
                <a href="index.php">Home</a>
                <a href="page2.html">Rekomendasi Skincare</a>

                <?php if (isset($_SESSION['username'])): ?>
                <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </nav>
            <figure>
                <img src="hello.jpg" alt="Heading Gambar" width="550" height="250">
            </figure>
        </header>

        <main class="container">
            <h1>SkinTep</h1>
            <p class="body"><strong>Solusi</strong> dari berbagai permasalahan kulit bisa kamu dapatkan dengan disertai penjelasan rinci dan rekomendasi skincare sesuai permasalahan kulit mu.</p>

            <section>
                <h2>Jenis Permasalahan Kulit</h2>
                <h3>Kulit Kering</h3>
                <p>Kulit kering merupakan kondisi ketika kulit <b>kekurangan kelembapan</b> sehingga terasa kasar, kaku, atau bahkan mengelupas. Biasanya kulit kering membutuhkan perawatan yang dapat melembapkan dan menjaga hidrasi kulit.</p>
                <figure class="gambar-kering">
                    <img src="kulitkering.jpg" alt="Gambar Kulit Kering" width="300" height="300">
                    <figcaption>Kulit Kering</figcaption>
                </figure>

                <h3>Kulit Berminyak</h3>
                <p>Kulit berminyak terjadi ketika <b>kelenjar sebaceous menghasilkan minyak (sebum) secara berlebihan</b>. Kondisi ini sering membuat wajah terlihat mengkilap dan lebih mudah berjerawat, sehingga membutuhkan produk yang dapat mengontrol minyak.</p>
                <figure class="gambar-berminyak">
                    <img src="kulitberminyak.jpg" alt="Gambar Kulit Berminyak" width="300" height="300">
                    <figcaption>Kulit Berminyak</figcaption>
                </figure>

                <h3>Kulit Kombinasi</h3>
                <p>Kulit kombinasi merupakan jenis kulit yang memiliki dua kondisi berbeda pada wajah, biasanya berminyak di area <i>T-zone</i> (dahi, hidung, dagu) dan kering di bagian pipi. Perawatan kulit kombinasi memerlukan produk yang dapat menyeimbangkan kelembapan dan minyak pada wajah.</p>
                <figure class="gambar-kombinasi">
                    <img src="kulitkombinasi.jpg" alt="Gambar Kulit Kombinasi" width="300" height="300">
                    <figcaption>Kulit Kombinasi</figcaption>
                </figure>

            </section>

            <section>
                <h2>Waktu Penggunaan Skincare Yang Optimal</h2>
                <p>Menjaga kesehatan kulit tidak hanya bergantung pada produk yang digunakan, tetapi juga pada waktu pemakaiannya. Penggunaan skincare yang tepat pada pagi dan malam hari dapat membantu kulit mendapatkan perawatan yang maksimal. Pada pagi hari, skincare berfungsi untuk melindungi kulit dari paparan sinar matahari, polusi, dan kotoran selama beraktivitas. Sementara itu, pada malam hari skincare berperan dalam membersihkan wajah secara menyeluruh serta membantu proses regenerasi kulit saat tubuh beristirahat. Dengan mengikuti jadwal penggunaan skincare yang rutin dan sesuai, kulit dapat tetap terjaga kelembapannya, terlihat lebih sehat, serta terhindar dari berbagai permasalahan kulit.</p>

                <table border="2">
                    <caption>Jadwal Rutin Penggunaan Skincare</caption>

                    <tbody>
                        <tr>
                            <th rowspan="6">Pagi</th>
                            <td>1. Facial Wash</td>
                        </tr>
                        <tr>
                            <td>2. Toner</td>
                        </tr>
                        <tr>
                            <td>3. Serum</td>
                        </tr>
                        <tr>
                            <td>4. Moisturizer</td>
                        </tr>
                        <tr>
                            <td>5. Sunscreen</td>
                        </tr>
                        <tr>
                            <td>6. Krim (opsional)</td>
                        </tr>

                        <tr>
                            <th rowspan="5">Malam</th>
                            <td>1. Double Cleansing</td>
                        </tr>
                        <tr>
                            <td>2. Toner</td>
                        </tr>
                        <tr>
                            <td>3. Serum</td>
                        </tr>
                        <tr>
                            <td>4. Moisturizer</td>
                        </tr>
                        <tr>
                            <td>5. Krim Malam</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Konsultasi Yuk! </h2>
                <p>Kesehatan kulit setiap orang berbeda-beda, sehingga perawatan yang dibutuhkan juga tidak selalu sama. Melalui form konsultasi ini, kamu dapat mengirimkan informasi mengenai kondisi dan permasalahan kulit yang sedang dialami. Data yang kamu isi akan membantu memberikan gambaran mengenai tipe dan kondisi kulitmu, sehingga dapat menjadi dasar dalam menentukan perawatan serta penggunaan skincare yang lebih tepat, efektif, dan sesuai dengan kebutuhan kulitmu.</p>        

                <form class="konsul"action="formKonsultasi.php" method="POST" enctype="multipart/form-data">
                    <fieldset>
                        <legend>Data Konsultasi</legend>
                        <label for="nama">Nama:</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan Nama" required><br>

                        <br><label for="umur">Usia:</label>
                        <input type="number" name="umur" required>

                        <p>Jenis Kulit:</p>
                        <input type="radio" id="kering" name="jenisKulit" value="Kering">
                        <label for="kering">Kering</label>
                        <input type="radio" id="berminyak" name="jenisKulit" value="Berminyak">
                        <label for="berminyak">Berminyak</label>
                        <input type="radio" id="kombinasi" name="jenisKulit" value="Kombinasi">
                        <label for="kombinasi">Kombinasi</label>

                        <p>Kondisi Kulit:</p>
                        <input type="checkbox" id="kusam" name="kondisiKulit[]" value="kusam">
                        <label for="kusam">Kusam</label>
                        <input type="checkbox" id="berjerawat" name="kondisiKulit[]" value="berjerawat">
                        <label for="berjerawat">Berjerawat</label>
                        <input type="checkbox" id="komedo" name="kondisiKulit[]" value="komedo">
                        <label for="komedo">Komedo</label>
                        <input type="checkbox" id="pori-poriBesar" name="kondisiKulit[]" value="pori-pori besar">
                        <label for="pori-poriBesar">Pori-pori besar</label>
                        <input type="checkbox" id="chickenSkin" name="kondisiKulit[]" value="chicken skin">
                        <label for="chickenSkin">Chicken skin</label><br>


                        <br><label for="email">Email:</label>
                        <input type="email" id="email" name="email" required><br>

                        <br><label for="rutinitas">Seberapa sering menggunakan skincare?:</label>
                        <select id="rutinitas" name="rutinitas">
                            <option value="">Pilih</option>
                            <option value="sering">Sering</option>
                            <option value="jarang">Jarang</option>
                            <option value="belum">Belum Pernah</option>
                        </select><br>

                        <br><label for="pertanyaan">Pertanyaan:</label>
                        <textarea id="pertanyaan" name="pertanyaan" rows="5" cols="70"></textarea>

                        <label for="foto">Upload Foto Kondisi Wajah:</label>
                        <input type="file" id="foto" name="foto" accept="image/*">
                    </fieldset>

                    <button type="submit" onclick="return tanya()">Daftar</button>
                    <p id="hasil"></p>
                </form>
            </section>

            <script>

            function tanya() {
                let inputan = confirm("Apakah Anda yakin ingin mengirim data?");

                if(inputan) {
                    document.getElementById("hasil").innerHTML = "Data Berhasil Terkirim";
                    return true;
                } else {
                    document.getElementById("hasil").innerHTML = "Pengiriman dibatalkan";
                    return false;
                }
            }
            </script>
        </main>

        <footer>
            <h3>Data Diri</h3>
            <p>Nama: Siti Ananda Rahma</p>
            <p>NIM: F1D02410095</p>
            <p>Kelas: B</p>
        </footer>
    </body>
    </html>