<!DOCTYPE html>
<html>

<head>
    <title>Perulangan Sederhana</title>
</head>

<body>

    <h2>Program Perulangan</h2>

    <label for="inputAngka">Masukkan angka:</label>
    <input type="number" id="inputAngka">
    <button onclick="jalankanPerulangan()">Jalankan</button>

    <div id="hasil">
        <!-- Hasil perulangan akan muncul di sini -->
    </div>

    <script>
        function jalankanPerulangan() {
            // Ambil nilai dari inputan
            const angka = document.getElementById("inputAngka").value;
            const hasilDiv = document.getElementById("hasil");

            // Kosongkan hasil sebelumnya
            hasilDiv.innerHTML = "";

            // Lakukan perulangan sebanyak angka yang diinput
            for (let i = 1; i <= angka; i++) {
                // Tambahkan teks perulangan ke dalam div hasil
                hasilDiv.innerHTML += "<p>Ini adalah perulangan ke-" + i + "</p>";
            }
        }
    </script>

</body>

</html>