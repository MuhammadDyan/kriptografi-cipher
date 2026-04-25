<?php
// ============================================================
//  index.php — Entry Point & Request Handler
//  Memuat cipher.php untuk logika, style.css untuk tampilan
// ============================================================

require_once 'cipher.php';

// ── Inisialisasi variabel ──
$output    = '';
$error     = '';
$algorithm = 'caesar';
$action    = '';
$message   = '';

// ── Proses form jika method POST ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $algorithm  = $_POST['algorithm'] ?? 'caesar';
    $message    = trim($_POST['message'] ?? '');
    $action     = $_POST['action'] ?? '';
    $is_encrypt = ($action === 'encrypt');

    if (empty($message)) {
        $error = 'Pesan tidak boleh kosong.';
    } elseif ($algorithm === 'caesar') {
        $key = isset($_POST['caesar_key']) ? (int)$_POST['caesar_key'] : 0;

        if ($key < 0 || $key > 25) {
            $error = 'Key Caesar harus antara 0 sampai 25.';
        } else {
            $output = caesar_cipher($message, $key, $is_encrypt);
        }
    } elseif ($algorithm === 'vigenere') {
        $key = trim($_POST['vigenere_key'] ?? '');

        if (empty($key) || !ctype_alpha($key)) {
            $error = 'Key Vigenère harus berupa huruf saja (A–Z).';
        } else {
            $output = vigenere_cipher($message, $key, $is_encrypt);
        }
    }
}

$hasResult = !empty($output) && empty($error);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CipherX</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">

    <!-- ── Header ── -->
    <div class="header">
        <div class="header-icon">🔐</div>
        <h1>CipherX</h1>
        <p>Enkripsi &amp; dekripsi pesan dengan mudah</p>
    </div>

    <!-- ── Main Card ── -->
    <div class="card">
        <form method="POST" action="">

            <!-- Algorithm Toggle -->
            <div class="algo-toggle">
                <input type="radio" name="algorithm" id="algo-caesar" value="caesar"
                    <?= ($algorithm === 'caesar') ? 'checked' : '' ?>>
                <label for="algo-caesar">Caesar Cipher</label>

                <input type="radio" name="algorithm" id="algo-vigenere" value="vigenere"
                    <?= ($algorithm === 'vigenere') ? 'checked' : '' ?>>
                <label for="algo-vigenere">Vigenère Cipher</label>
            </div>

            <!-- Pesan -->
            <div class="form-group">
                <label for="message">Pesan</label>
                <textarea
                    name="message"
                    id="message"
                    placeholder="Ketik pesan di sini..."><?= htmlspecialchars($message) ?></textarea>
            </div>

            <!-- Caesar Key -->
            <div id="caesarPanel" class="key-panel">
                <div class="form-group">
                    <label for="caesar_key">Shift Key (0 – 25)</label>
                    <input
                        type="number"
                        name="caesar_key"
                        id="caesar_key"
                        min="0" max="25"
                        value="<?= htmlspecialchars($_POST['caesar_key'] ?? '3') ?>"
                        placeholder="Contoh: 3">
                </div>
            </div>

            <!-- Vigenère Key -->
            <div id="vigenerePanel" class="key-panel">
                <div class="form-group">
                    <label for="vigenere_key">Keyword (Huruf A–Z)</label>
                    <input
                        type="text"
                        name="vigenere_key"
                        id="vigenere_key"
                        value="<?= htmlspecialchars($_POST['vigenere_key'] ?? '') ?>"
                        placeholder="Contoh: KUNCI">
                </div>
            </div>

            <!-- Buttons -->
            <div class="btn-row">
                <button type="submit" name="action" value="encrypt" class="btn btn-encrypt">
                    🔒 Enkripsi
                </button>
                <button type="submit" name="action" value="decrypt" class="btn btn-decrypt">
                    🔓 Dekripsi
                </button>
            </div>

        </form>

        <!-- ── Output / Error ── -->
        <?php if (!empty($error)): ?>
            <div class="output error">
                <div class="output-label">⚠ Error</div>
                <div class="output-text"><?= htmlspecialchars($error) ?></div>
            </div>

        <?php elseif ($hasResult): ?>
            <div class="output success">
                <div class="output-header">
                    <span class="output-label">
                        <?= $action === 'encrypt' ? '🔒 Hasil Enkripsi' : '🔓 Hasil Dekripsi' ?>
                    </span>
                    <button class="copy-btn" onclick="copyOutput()" type="button">Salin</button>
                </div>
                <div class="output-text" id="outputText">
                    <?= htmlspecialchars($output) ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <div class="footer">Caesar &amp; Vigenère Cipher &mdash; Muhammad Dyan</div>

</div>

<script>
    // ── Toggle panel key sesuai algoritma ──
    function updatePanels() {
        const algo = document.querySelector('input[name="algorithm"]:checked').value;
        document.getElementById('caesarPanel').classList.toggle('active', algo === 'caesar');
        document.getElementById('vigenerePanel').classList.toggle('active', algo === 'vigenere');
    }

    // Init saat load
    updatePanels();

    // Update saat radio berubah
    document.querySelectorAll('input[name="algorithm"]').forEach(r => {
        r.addEventListener('change', updatePanels);
    });

    // ── Vigenère key: paksa uppercase, blokir non-huruf ──
    document.getElementById('vigenere_key').addEventListener('input', function () {
        this.value = this.value.replace(/[^a-zA-Z]/g, '').toUpperCase();
    });

    // ── Copy to clipboard ──
    function copyOutput() {
        const text = document.getElementById('outputText')?.innerText?.trim();
        if (!text) return;

        navigator.clipboard.writeText(text).then(() => {
            const btn = document.querySelector('.copy-btn');
            btn.textContent = 'Tersalin!';
            setTimeout(() => btn.textContent = 'Salin', 2000);
        });
    }
</script>
</body>
</html>