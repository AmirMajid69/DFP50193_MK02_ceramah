<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Ceramah Pakar</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
    <div class="container">
        <section id="iklan">
            <h1>Seminar Scammer Digital 2026</h1> <img src="pensyarah.jpeg" alt="Foto Penceramah"> <h3>Prof. Dr. Amir (Pakar Tipu Maklumat)</h3> <p><strong>Sinopsis:</strong> Pelajari strategi terkini dalam revolusi industri dan bagaimana mengadaptasi AI dalam kerjaya anda.</p>
            <p><strong>Logistik:</strong> 15 Mac 2026 | 9:00 AM | Ku Inn Motel & Hotel, Arau Perlis </p>
            <p><strong>Yuran:</strong> RM 50.00 seorang</p>
            <p><strong>Hubungi:</strong> 011-58767676</p>
        </section>

        <form action="pengesahan.php" method="POST" enctype="multipart/form-data"> <input type="text" name="nama" placeholder="Nama Penuh" required> <input type="email" name="email" placeholder="Alamat E-mel" required> <input type="text" name="tel" placeholder="Nombor Telefon" required> <select name="kategori" required> <option value="">Pilih Kategori</option>
                <option value="Pelajar">Pelajar</option>
                <option value="Pensyarah">Pensyarah</option>
                <option value="Orang Awam">Orang Awam</option>
                <option value="Korporat">Korporat</option>
            </select>

            <input type="number" name="bilSlot" placeholder="Bilangan Slot" min="1" required> <label>Bukti Pembayaran (Resit):</label>
            <input type="file" name="bukti" required> <label>
                <input type="checkbox" name="perakuan" required> Saya bersetuju dengan Terma & Syarat 
            </label>

            <button type="submit">Hantar Pendaftaran</button>
        </form>
    </div>
</body>
</html>