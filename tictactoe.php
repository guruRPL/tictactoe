<?php
session_start();

// Inisialisasi papan permainan
if (!isset($_SESSION['board'])) {
    $_SESSION['board'] = array_fill(0, 9, ' '); // Papan permainan kosong
    $_SESSION['current_player'] = 'X'; // Pemain pertama adalah X
    $_SESSION['winner'] = null; // Tidak ada pemenang pada awalnya
}

// Fungsi untuk memeriksa pemenang
function check_winner($board, $player) {
    // Cek baris
    for ($i = 0; $i <= 6; $i += 3) {
        if ($board[$i] === $board[$i+1] && $board[$i+1] === $board[$i+2] && $board[$i] === $player) {
            return true;
        }
    }

    // Cek kolom
    for ($i = 0; $i < 3; $i++) {
        if ($board[$i] === $board[$i+3] && $board[$i+3] === $board[$i+6] && $board[$i] === $player) {
            return true;
        }
    }

    // Cek diagonal
    if ($board[0] === $board[4] && $board[4] === $board[8] && $board[0] === $player) {
        return true;
    }
    if ($board[2] === $board[4] && $board[4] === $board[6] && $board[2] === $player) {
        return true;
    }

    return false;
}

// Fungsi untuk memeriksa apakah papan penuh
function is_board_full($board) {
    return !in_array(' ', $board);
}

// Proses aksi pemain (mengklik kotak)
if (isset($_POST['move']) && $_SESSION['winner'] === null) {
    $move = $_POST['move'];
    $current_player = $_SESSION['current_player'];

    // Pastikan posisi yang dipilih masih kosong
    if ($_SESSION['board'][$move] === ' ') {
        $_SESSION['board'][$move] = $current_player;
        if (check_winner($_SESSION['board'], $current_player)) {
            $_SESSION['winner'] = $current_player;
        } elseif (is_board_full($_SESSION['board'])) {
            $_SESSION['winner'] = 'Draw';
        } else {
            // Ganti giliran pemain
            $_SESSION['current_player'] = ($current_player === 'X') ? 'O' : 'X';
        }
    }
}

// Reset permainan
if (isset($_POST['reset'])) {
    $_SESSION['board'] = array_fill(0, 9, ' ');
    $_SESSION['current_player'] = 'X';
    $_SESSION['winner'] = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permainan Tic Tac Toe</title>
    <style>
        table {
            margin: 20px auto;
            border-collapse: collapse;
        }
        td {
            width: 60px;
            height: 60px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #000;
            font-size: 24px;
            cursor: pointer;
        }
        button {
            display: block;
            margin: 20px auto;
            padding: 10px;
            font-size: 16px;
        }
        .winner {
            text-align: center;
            font-size: 24px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Permainan Tic Tac Toe</h2>

    <?php if ($_SESSION['winner']): ?>
        <div class="winner">
            <?php if ($_SESSION['winner'] === 'Draw'): ?>
                <p>Permainan berakhir seri!</p>
            <?php else: ?>
                <p>Pemenang: Pemain <?php echo $_SESSION['winner']; ?></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div style="text-align:center;">
            <p>Giliran Pemain: <?php echo $_SESSION['current_player']; ?></p>
        </div>
    <?php endif; ?>

    <form method="post">
        <table>
            <?php for ($row = 0; $row < 3; $row++): ?>
                <tr>
                    <?php for ($col = 0; $col < 3; $col++): ?>
                        <?php $index = $row * 3 + $col; ?>
                        <td>
                            <?php if ($_SESSION['board'][$index] === ' ' && $_SESSION['winner'] === null): ?>
                                <button type="submit" name="move" value="<?php echo $index; ?>" style="width: 100%; height: 100%; font-size: 24px;"><?php echo $_SESSION['board'][$index]; ?></button>
                            <?php else: ?>
                                <?php echo $_SESSION['board'][$index]; ?>
                            <?php endif; ?>
                        </td>
                    <?php endfor; ?>
                </tr>
            <?php endfor; ?>
        </table>
    </form>

    <?php if ($_SESSION['winner'] !== null): ?>
        <form method="post">
            <button type="submit" name="reset">Mulai Permainan Baru</button>
        </form>
    <?php endif; ?>

</body>
</html>
