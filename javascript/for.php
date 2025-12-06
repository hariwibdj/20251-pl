<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Perulangan dari Input</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 400px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 8px;
        }

        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .hasil {
            margin-top: 20px;
            padding: 10px;
            border: 1px dashed #007bff;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Perulangan Berdasarkan Angka</h2>
        <form id="perulanganForm">
            <label for="angkaInput">Masukkan Angka:</label>
            <input type="number" id="angkaInput" min="1" required>
            <button type="button" onclick="jalankanPerulangan()">Tampilkan Perulangan</button>
        </form>

        <div id="hasilPerulangan" class="hasil">
            <!-- Hasil perulangan akan ditampilkan di sini -->
        </div>
    </div>

    <script>
        function jalankanPerulangan() {
            // 1. Ambil nilai dari input form
            const angkaString = document.getElementById('angkaInput').value;
            const angka = parseInt(angkaString); // Konversi string ke integer

            // 2. Ambil elemen div untuk menampilkan hasil
            const hasilDiv = document.getElementById('hasilPerulangan');
            hasilDiv.innerHTML = ''; // Kosongkan hasil sebelumnya

            // 3. Lakukan validasi input
            if (isNaN(angka) || angka < 1) {
                hasilDiv.innerHTML = '<p style="color: red;">Mohon masukkan angka yang valid (lebih besar dari 0).</p>';
                return;
            }

            // 4. Lakukan perulangan
            for (let i = 1; i <= angka; i++) {
                // Buat elemen paragraf baru untuk setiap iterasi
                const p = document.createElement('p');
                p.textContent = `Ini adalah perulangan ke-${i}.`;
                hasilDiv.appendChild(p); // Tambahkan elemen ke dalam div hasil
            }
        }
    </script>

</body>

</html>