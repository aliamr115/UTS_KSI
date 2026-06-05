<?php
//inisialisasi awal
$teks_input = "";
$teks_hasil = "";
$status = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['teks'])) {
        $teks_input = $_POST['teks'];

        // proses enkripsi
        if (isset($_POST['encrypt'])) {
            $status = "encrypt";
            $caesar = "";
            
            for ($i = 0; $i < strlen($teks_input); $i++) {
                $char = $teks_input[$i];
                
                // Jika Huruf Besar (A-Z)
                if ($char >= 'A' && $char <= 'Z') {
                    $ascii = ord($char);
                    $caesar .= chr((($ascii - 65 + 5) % 26) + 65);
                // Jika Huruf Kecil (a-z)
                } else if ($char >= 'a' && $char <= 'z') {
                    $ascii = ord($char);
                    $caesar .= chr((($ascii - 97 + 5) % 26) + 97);
                } else {
                    $caesar .= $char; // Karakter lain (angka/simbol) tetap
                }
            }
            // Balik string hasil Caesar dan ubah spasi jadi underscore
            $teks_hasil = str_replace(" ", "_", strrev($caesar));

        // proses dekripsi
        } else if (isset($_POST['decrypt'])) {
            $status = "decrypt";
            // Kembalikan underscore jadi spasi lalu balik teksnya sebelum dihitung mundur
            $step1 = strrev(str_replace("_", " ", $teks_input));
            $plaintext = "";
            
            for ($i = 0; $i < strlen($step1); $i++) {
                $char = $step1[$i];
                
                // Jika Huruf Besar (A-Z)
                if ($char >= 'A' && $char <= 'Z') {
                    $ascii = ord($char);
                    $plaintext .= chr((($ascii - 65 - 5 + 26) % 26) + 65);
                // Jika Huruf Kecil (a-z)
                } else if ($char >= 'a' && $char <= 'z') {
                    $ascii = ord($char);
                    $plaintext .= chr((($ascii - 97 - 5 + 26) % 26) + 97);
                } else {
                    $plaintext .= $char; // Karakter lain tetap
                }
            }
            $teks_hasil = $plaintext;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Keamanan Sistem Informasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e0eafc 0%, #3c495c 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .main-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .header-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .header-section h3 {
            font-size: 24px;
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .header-section p {
            font-size: 13px;
            color: #6b7280;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"] {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            font-size: 15px;
            color: #1f2937;
            background-color: #f9fafb;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus {
            border-color: #4f46e5;
            background-color: #ffffff;
            outline: none;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .action-container {
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-encrypt { 
            background-color: #65c0a1; 
        }
        .btn-encrypt:hover { 
            background-color: #059669;
            transform: translateY(-1px);
        }

        .btn-decrypt { 
            background-color: #7aa1df; 
        }
        .btn-decrypt:hover { 
            background-color: #2563eb;
            transform: translateY(-1px);
        }
        
        .btn:active {
            transform: translateY(1px);
        }

        /* Base styling untuk output card */
        .output-card {
            margin-top: 25px;
            padding: 22px;
            border-radius: 14px;
            position: relative;
            border: 1px solid #e2e8f0;
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.5), 0 4px 12px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        .output-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }

        /* Style Khusus Kartu Hasil Enkripsi */
        .card-encrypt {
            background: linear-gradient(135deg, #ffffff 0%, #f4fbf7 100%);
        }
        .card-encrypt::before {
            background: linear-gradient(to bottom, #10b981, #059669);
        }
        .card-encrypt .badge {
            color: #047857;
            background-color: #d1fae5;
        }
        .card-encrypt code {
            color: #10b981; /* Warna teks output enkripsi disesuaikan tema hijau */
            border-color: #b1e7c4;
            background-color: #f0fdf4;
        }

        /* Style Khusus Kartu Hasil Dekripsi */
        .card-decrypt {
            background: linear-gradient(135deg, #ffffff 0%, #f4f8ff 100%);
        }
        .card-decrypt::before {
            background: linear-gradient(to bottom, #3b82f6, #2563eb);
        }
        .card-decrypt .badge {
            color: #1d4ed8;
            background-color: #dbeafe;
        }
        .card-decrypt code {
            color: #3b82f6; /* Warna teks output dekripsi disesuaikan tema biru */
            border-color: #bfdbfe;
            background-color: #eff6ff;
        }

        .badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 6px;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .output-row p {
            font-size: 14px;
            color: #475569;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .output-row p:last-child {
            margin-bottom: 0;
        }

        .output-row strong {
            color: #1e293b;
            font-weight: 600;
        }

        code {
            font-family: 'Courier New', Courier, monospace;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            border: 1px solid #e2e8f0;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="main-card">
    <div class="header-section">
        <h3>Aplikasi AMRCipher</h3>
    </div>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Masukkan Kata / Kalimat</label>
            <input type="text" name="teks" value="<?php echo htmlspecialchars($teks_input); ?>" placeholder="Ketik pesan di sini..." autocomplete="off" required>
        </div>
        
        <div class="action-container">
            <button type="submit" name="encrypt" class="btn btn-encrypt">Enkripsi</button>
            <button type="submit" name="decrypt" class="btn btn-decrypt">Dekripsi</button>
        </div>
    </form>

    <?php if ($teks_hasil != ""): ?>
        <?php if ($status == "encrypt"): ?>
            <div class="output-card card-encrypt">
                <span class="badge">Hasil Enkripsi</span>
                <div class="output-row">
                    <p>Teks Awal: <strong><?php echo htmlspecialchars($teks_input); ?></strong></p>
                    <p>Hasil Proses: <code><?php echo htmlspecialchars($teks_hasil); ?></code></p>
                </div>
            </div>
        <?php else: ?>
            <div class="output-card card-decrypt">
                <span class="badge">Hasil Dekripsi</span>
                <div class="output-row">
                    <p>Teks Cipher: <strong><?php echo htmlspecialchars($teks_input); ?></strong></p>
                    <p>Hasil Proses: <code><?php echo htmlspecialchars($teks_hasil); ?></code></p>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>