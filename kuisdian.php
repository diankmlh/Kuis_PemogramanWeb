<?php
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'reset') {
    unset($_SESSION['database_mahasiswa']);
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 10px;
            line-height: 1.4;
            min-height: 100vh;
            font-size: 12px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        h1, h2, h3 {
            color: #2d3748;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 600;
        }
        
        h1 {
            color: #2d3748;
            font-size: 1.5em;
            margin-bottom: 20px;
        }
        
        h1:after {
            content: '';
            display: block;
            width: 50px;
            height: 2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 8px auto;
            border-radius: 1px;
        }
        
        .form-section {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        
        .form-group {
            margin-bottom: 12px;
        }
        
        label {
            display: block;
            margin-bottom: 4px;
            font-weight: 600;
            color: #4a5568;
            font-size: 11px;
        }
        
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 12px;
            transition: all 0.2s ease;
            background: #f7fafc;
        }
        
        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            border-color: #667eea;
            background: white;
            outline: none;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            height: 60px;
            resize: vertical;
            font-size: 12px;
        }
        
        .radio-group, .checkbox-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 4px;
        }
        
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 6px;
        }
        
        .radio-item, .checkbox-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 8px;
            background: #f7fafc;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            font-size: 11px;
        }
        
        input[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        input[type="submit"]:hover {
            transform: translateY(-1px);
        }
        
        .search-form {
            border-left: 2px solid #667eea;
        }
        
        .biodata-form {
            border-left: 2px solid #48bb78;
        }
        
        .biodata-form input[type="submit"] {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        }
        
        .result-section {
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            border-radius: 6px;
            overflow: hidden;
            font-size: 11px;
        }
        
        table, th, td {
            border: 1px solid #e2e8f0;
        }
        
        th, td {
            padding: 8px 10px;
            text-align: left;
        }
        
        th {
            background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
            color: white;
            font-weight: 600;
            font-size: 11px;
        }
        
        tr:nth-child(even) {
            background-color: #f7fafc;
        }
        
        .search-result {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 6px;
            margin-top: 12px;
            text-align: center;
            font-size: 12px;
        }
        
        .message {
            padding: 10px 12px;
            margin: 12px 0;
            border-radius: 6px;
            text-align: center;
            font-weight: 600;
            font-size: 12px;
            color: white;
        }
        
        .success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        }
        
        .info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .section-title {
            color: #2d3748;
            padding: 0;
            margin-bottom: 12px;
            text-align: left;
            font-size: 1.1em;
            position: relative;
            padding-left: 10px;
        }
        
        .section-title:before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 2px;
            height: 16px;
            border-radius: 1px;
        }
        
        .biodata-form .section-title:before {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        }
        
        .search-form .section-title:before {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        
        .reset-button {
            background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
            color: white;
            font-size: 12px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            margin-top: 12px;
        }
        
        .reset-button:hover {
            transform: translateY(-1px);
        }
        
        .no-result {
            text-align: center;
            color: #718096;
            margin-top: 12px;
            font-style: italic;
            font-size: 12px;
        }
        
        hr {
            border: none;
            height: 1px;
            background: #e2e8f0;
            margin: 20px 0;
        }
        
        .data-counter {
            text-align: center;
            margin-top: 12px;
            color: #718096;
            font-size: 11px;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 15px;
            }
            
            .form-section {
                padding: 12px;
            }
            
            h1 {
                font-size: 1.3em;
            }
            
            .checkbox-group {
                grid-template-columns: 1fr;
            }
            
            body {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>BIODATA MAHASISWA</h1>
        
        <!-- Form Biodata Mahasiswa (POST) -->
        <div class="form-section biodata-form">
            <h2 class="section-title">Form Biodata Mahasiswa</h2>
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap:</label>
                        <input type="text" id="nama" name="nama" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nim">NIM:</label>
                        <input type="text" id="nim" name="nim" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="prodi">Program Studi:</label>
                    <select id="prodi" name="prodi" required>
                        <option value="">-- Pilih Program Studi --</option>
                        <?php
                        $program_studi = [
                            "Informatika", "Sistem Informasi", "Teknik Elektro", 
                            "Teknik Industri", "Teknik Mesin", "Teknik Metalurgi", 
                            "Teknik Kimia", "Teknik Sipil", "Statistika"
                        ];
                        
                        foreach ($program_studi as $prodi_option) {
                            echo "<option value=\"$prodi_option\">$prodi_option</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Jenis Kelamin:</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" required>
                            <label for="laki">Laki-laki</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan">
                            <label for="perempuan">Perempuan</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Hobi:</label>
                    <div class="checkbox-group">
                        <?php
                        $hobi_options = [
                            "Membaca", "Olahraga", "Memasak", "Menulis", 
                            "Menyanyi", "Menari", "Menonton", "Gaming"
                        ];
                        
                        foreach ($hobi_options as $index => $hobi_option) {
                            echo "
                            <div class='checkbox-item'>
                                <input type='checkbox' id='hobi" . ($index + 1) . "' name='hobi[]' value='$hobi_option'>
                                <label for='hobi" . ($index + 1) . "'>$hobi_option</label>
                            </div>";
                        }
                        ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat:</label>
                    <textarea id="alamat" name="alamat" required></textarea>
                </div>
                
                <div style="text-align: center;">
                    <input type="submit" value="Submit Biodata">
                </div>
            </form>
            
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nama'])) {
                $nama = htmlspecialchars($_POST['nama']);
                $nim = htmlspecialchars($_POST['nim']);
                $prodi = htmlspecialchars($_POST['prodi']);
                $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
                $alamat = htmlspecialchars($_POST['alamat']);
                
                $hobi = [];
                if (isset($_POST['hobi'])) {
                    foreach ($_POST['hobi'] as $hobi_item) {
                        $hobi[] = htmlspecialchars($hobi_item);
                    }
                }
                $hobi_text = !empty($hobi) ? implode(", ", $hobi) : "Tidak ada hobi yang dipilih";
                
                $data_baru = [
                    "nama" => $nama,
                    "nim" => $nim,
                    "prodi" => $prodi,
                    "jenis_kelamin" => $jenis_kelamin,
                    "hobi" => $hobi_text,
                    "alamat" => $alamat
                ];
                $_SESSION['database_mahasiswa'][] = $data_baru;
                
                echo "<div class='result-section'>";
                echo "<h3 style='color: #2d3748; margin-bottom: 12px; font-size: 1em;'>Biodata Berhasil Ditambahkan!</h3>";
                echo "<div class='message success'>✓ Data berhasil disimpan!</div>";
                echo "<table>";
                echo "<tr><th>Field</th><th>Data</th></tr>";
                echo "<tr><td>Nama</td><td>$nama</td></tr>";
                echo "<tr><td>NIM</td><td>$nim</td></tr>";
                echo "<tr><td>Prodi</td><td>$prodi</td></tr>";
                echo "<tr><td>JK</td><td>$jenis_kelamin</td></tr>";
                echo "<tr><td>Hobi</td><td>$hobi_text</td></tr>";
                echo "<tr><td>Alamat</td><td>$alamat</td></tr>";
                echo "</table>";
                echo "</div>";
            }
            ?>
        </div>
        
        <hr>
        
        <!-- Form Pencarian (GET) -->
        <div class="form-section search-form">
            <h2 class="section-title">Form Pencarian Mahasiswa</h2>
            <form method="GET" action="">
                <div class="form-group">
                    <label for="keyword">Kata Kunci Pencarian:</label>
                    <input type="text" id="keyword" name="keyword" required>
                </div>
                <div style="text-align: center;">
                    <input type="submit" value="Cari Data">
                </div>
            </form>
            
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['keyword'])) {
                $keyword = htmlspecialchars($_GET['keyword']);
                
                if (!empty($keyword)) {
                    echo "<div class='search-result'>";
                    echo "<h3 style='color: #2d3748; margin-bottom: 8px; font-size: 1em;'>Hasil Pencarian</h3>";
                    echo "<p style='color: #4a5568; font-size: 12px;'>Anda mencari: <strong>\"$keyword\"</strong></p>";
                    
                    $hasil_pencarian = [];
                    
                    if (isset($_SESSION['database_mahasiswa']) && is_array($_SESSION['database_mahasiswa'])) {
                        foreach ($_SESSION['database_mahasiswa'] as $mahasiswa) {
                            if (stripos($mahasiswa['nama'], $keyword) !== false ||
                                stripos($mahasiswa['nim'], $keyword) !== false ||
                                stripos($mahasiswa['prodi'], $keyword) !== false) {
                                
                                $hasil_pencarian[] = $mahasiswa;
                            }
                        }
                    }
                    
                    if (!empty($hasil_pencarian)) {
                        echo "<h4 style='color: #2d3748; margin: 12px 0 8px 0; font-size: 0.9em;'>Data Ditemukan:</h4>";
                        echo "<table>";
                        echo "<tr><th>Nama</th><th>NIM</th><th>Prodi</th><th>JK</th></tr>";
                        foreach ($hasil_pencarian as $hasil) {
                            echo "<tr>";
                            echo "<td>" . $hasil['nama'] . "</td>";
                            echo "<td>" . $hasil['nim'] . "</td>";
                            echo "<td>" . $hasil['prodi'] . "</td>";
                            echo "<td>" . $hasil['jenis_kelamin'] . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<p class='no-result'>Data tidak ditemukan.</p>";
                    }
                    echo "</div>";
                }
            }
            ?>
        </div>
        
        <hr>
        
        <!-- Reset Button -->
        <form method="GET" action="">
            <button type="submit" name="action" value="reset" class="reset-button">
                🔄 Reset Data
            </button>
        </form>
        
        <?php
        if (isset($_SESSION['database_mahasiswa']) && is_array($_SESSION['database_mahasiswa'])) {
            $jumlah_data = count($_SESSION['database_mahasiswa']);
            echo "<div class='data-counter'>";
            echo "<strong>Total data: $jumlah_data mahasiswa</strong>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>