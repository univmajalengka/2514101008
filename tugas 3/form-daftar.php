<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulir Pendaftaran Siswa</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(120deg, #0755bd, #00b9df);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
}

.container {
    width: 850px;
    max-width: 100%;
    display: flex;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* Bagian kiri */
.left {
    width: 40%;
    background: linear-gradient(150deg, #063c9c, #087bd9);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 30px;
}

.left .icon {
    font-size: 65px;
    margin-bottom: 25px;
}

.left h2 {
    margin-bottom: 15px;
    font-size: 23px;
}

.left p {
    font-size: 14px;
    line-height: 1.7;
}

.info {
    margin-top: 30px;
    background: rgba(255,255,255,0.15);
    padding: 18px;
    border-radius: 12px;
    width: 100%;
    line-height: 1.8;
    font-size: 13px;
}

/* Bagian kanan */
.right {
    width: 60%;
    padding: 40px;
}

.right h2 {
    color: #173d78;
    margin-bottom: 10px;
}

.subtitle {
    color: #888;
    font-size: 13px;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    color: #444;
    margin-bottom: 8px;
}

input, textarea, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    background: #fafafa;
}

input:focus, textarea:focus, select:focus {
    border-color: #087bd9;
    background: white;
}

textarea {
    height: 75px;
    resize: vertical;
}

button {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg, #0755bd, #00a9df);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #063c9c;
}

@media (max-width: 650px) {
    .container {
        flex-direction: column;
    }

    .left, .right {
        width: 100%;
    }

    .left {
        padding: 25px;
    }

    .right {
        padding: 25px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="left">
        <div class="icon">🎓</div>

        <h2>Selamat Datang!</h2>

        <p>
            Bergabunglah bersama kami untuk meraih
            masa depan yang cerah melalui pendidikan
            yang berkualitas.
        </p>

        <div class="info">
            📚 <b>Pendaftaran Siswa Baru</b>
            <br>
            Tahun Ajaran 2026/2027
            <br>
            Mari wujudkan impian bersama!
        </div>
    </div>

    <div class="right">

        <h2>Formulir Pendaftaran</h2>

        <p class="subtitle">
            Silakan lengkapi data diri Anda dengan benar.
        </p>

        <form action="proses-pendaftaran-2.php" method="POST">

            <div class="form-group">
                <label>👤 Nama Lengkap</label>
                <input type="text" name="nama"
                placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label>📍 Alamat</label>
                <textarea name="alamat"
                placeholder="Masukkan alamat lengkap" required></textarea>
            </div>

            <div class="form-group">
                <label>⚤ Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>🕊 Agama</label>
                <select name="agama" required>
                    <option value="">Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                </select>
            </div>

            <div class="form-group">
                <label>🏫 Sekolah Asal</label>
                <input type="text" name="sekolah_asal"
                placeholder="Masukkan nama sekolah" required>
            </div>

            <button type="submit" name="daftar">
                Daftar Sekarang
            </button>

        </form>

    </div>

</div>

</body>
</html>