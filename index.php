<?php session_start(); 
if (!isset($_SESSION['balance'])) { $_SESSION['balance'] = 100; }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark Dice Kasyno</title>
    <style>
        :root {
            --bg-dark: #121212;
            --panel-dark: #1e1e1e;
            --accent-neon: #00e6ff;
            --accent-gold: #f1c40f;
            --text-main: #ecf0f1;
            --shadow-glow: 0 0 15px rgba(0, 230, 255, 0.5);
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        .container {
            background-color: var(--panel-dark);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.7), var(--shadow-glow);
            text-align: center;
            width: 400px;
            border: 1px solid rgba(0, 230, 255, 0.2);
            transition: transform 0.3s;
        }

        h1 { margin-top: 0; color: var(--accent-gold); text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 0 10px rgba(241, 196, 15, 0.5); }

        .balance-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .balance-box {
            background: rgba(0, 230, 255, 0.1);
            color: var(--accent-neon);
            padding: 10px 20px;
            font-size: 24px;
            font-weight: bold;
            border-radius: 5px;
            border: 1px solid var(--accent-neon);
            box-shadow: var(--shadow-glow);
        }
        #reset-btn { background: none; border: 1px solid rgba(231, 76, 60, 0.5); color: #e74c3c; width: auto; padding: 5px 10px; font-size: 12px; cursor: pointer; border-radius: 4px; transition: 0.3s; }
        #reset-btn:hover { background: rgba(231, 76, 60, 0.2); box-shadow: 0 0 10px rgba(231, 76, 60, 0.5); }

        .form-group { margin-bottom: 15px; text-align: left; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: rgba(236, 240, 241, 0.7); font-size: 14px; }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
            background-color: rgba(0,0,0,0.3);
            color: var(--text-main);
            transition: 0.3s;
        }
        input:focus, select:focus { border-color: var(--accent-neon); outline: none; box-shadow: 0 0 10px rgba(0, 230, 255, 0.3); }

        /* Stylizacja dużego przycisku rzutu */
        #roll-btn {
            background: linear-gradient(45deg, #e74c3c, #f39c12);
            color: white;
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            margin-top: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
            transition: 0.3s, transform 0.1s;
        }
        #roll-btn:hover { box-shadow: 0 8px 20px rgba(231, 76, 60, 0.6), 0 0 15px rgba(243, 156, 18, 0.5); transform: translateY(-2px); }
        #roll-btn:active { transform: translateY(1px) scale(0.99); }
        #roll-btn:disabled { background: #555; cursor: not-allowed; box-shadow: none; }

        /* Animacja Potrząsania Kośćmi */
        @keyframes diceShake {
            0% { transform: translate(2px, 1px) rotate(0deg); }
            10% { transform: translate(-1px, -2px) rotate(-1deg); }
            20% { transform: translate(-3px, 0px) rotate(1deg); }
            30% { transform: translate(0px, 2px) rotate(0deg); }
            40% { transform: translate(1px, -1px) rotate(1deg); }
            50% { transform: translate(-1px, 2px) rotate(-1deg); }
            60% { transform: translate(-3px, 1px) rotate(0deg); }
            70% { transform: translate(2px, 1px) rotate(-1deg); }
            80% { transform: translate(-1px, -1px) rotate(1deg); }
            90% { transform: translate(2px, 2px) rotate(0deg); }
            100% { transform: translate(1px, -2px) rotate(-1deg); }
        }

        #dice-area {
            margin-top: 25px;
            display-style: flex;
            justify-content: center;
            gap: 15px;
            font-size: 50px;
            height: 60px; /* Zapobiega skakaniu layoutu */
        }
        .dice { display: none; filter: drop-shadow(0 0 10px rgba(255,255,255,0.4)); }
        .shaking { display: block; animation: diceShake 0.5s infinite; color: #555; }

        #result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            display: none;
            font-size: 18px;
            transition: 0.5s;
        }

        /* Neonowe efekty wygranej i przegranej */
        .win { 
            background-color: rgba(39, 174, 96, 0.1); 
            color: #2ecc71; 
            border: 1px solid #2ecc71; 
            box-shadow: 0 0 15px rgba(46, 204, 113, 0.4);
            animation: winPulse 1.5s infinite;
        }
        .lose { 
            background-color: rgba(127, 140, 141, 0.1); 
            color: rgba(236, 240, 241, 0.6); 
            border: 1px solid rgba(127, 140, 141, 0.3); 
        }

        @keyframes winPulse {
            0% { box-shadow: 0 0 15px rgba(46, 204, 113, 0.4); }
            50% { box-shadow: 0 0 25px rgba(46, 204, 113, 0.7), 0 0 5px #fff; }
            100% { box-shadow: 0 0 15px rgba(46, 204, 113, 0.4); }
        }

        .total-glow { font-size: 32px; font-weight: bold; color: var(--accent-neon); text-shadow: 0 0 15px var(--accent-neon); margin: 5px 0; }
    </style>
</head>
<body>

<div class="container" id="main-container">
    <h1>Dark Dice</h1>
    
    <div class="balance-header">
        <button id="reset-btn" onclick="resetBalance()">Resetuj</button>
        <div class="balance-box">💎 <span id="balance"><?php echo $_SESSION['balance']; ?></span></div>
    </div>

    <div class="form-group">
        <label>Twój zakład:</label>
        <select id="guess">
            <option value="2">Dokładnie 2 (x20)</option>
            <option value="3-4">Suma 3-4 (x5)</option>
            <option value="5-9" selected>Suma 5-9 (x1.5)</option>
            <option value="10">Dokładnie 10 (x8)</option>
            <option value="11">Dokładnie 11 (x12)</option>
            <option value="12">Dokładnie 12 (x20)</option>
        </select>
    </div>

    <div class="form-group">
        <label>Stawka (min 1):</label>
        <input type="number" id="bet" min="1" value="10">
    </div>

    <button id="roll-btn" onclick="play()">RZUĆ KOŚĆMI!</button>

    <div id="dice-area">
        <span id="dice-placeholder" class="dice">🎲 🎲</span>
        <span id="dice-final" class="dice"></span>
    </div>

    <div id="result"></div>
</div>

<script>
    const diceIcons = ["", "⚀", "⚁", "⚂", "⚃", "⚄", "⚅"];

    async function play() {
        const betInput = document.getElementById('bet');
        const rollBtn = document.getElementById('roll-btn');
        const dicePlaceholder = document.getElementById('dice-placeholder');
        const diceFinal = document.getElementById('dice-final');
        const resultDiv = document.getElementById('result');
        const balanceSpan = document.getElementById('balance');

        const bet = betInput.value;
        const guess = document.getElementById('guess').value;

        if(bet <= 0) { alert("Stawka musi być dodatnia!"); return; }

        // --- FAZA 1: Blokada UI i Animacja "Potrząsania" ---
        rollBtn.disabled = true;
        betInput.disabled = true;
        resultDiv.style.display = 'none';
        diceFinal.style.display = 'none';
        
        dicePlaceholder.style.display = 'block';
        dicePlaceholder.classList.add('shaking'); // Start animacji CSS

        try {
            // --- FAZA 2: Zapytanie do PHP (w tle animacji) ---
            const response = await fetch('roll.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ bet: bet, guess: guess })
            });
            const data = await response.json();

            // Sztuczne opóźnienie (np. 1s), aby animacja "trzęsienia" trwała chwilę
            await new Promise(resolve => setTimeout(resolve, 1000));

            // --- FAZA 3: Wyświetlenie Wyniku ---
            dicePlaceholder.classList.remove('shaking');
            dicePlaceholder.style.display = 'none';

            if (data.error) {
                alert(data.error);
                rollBtn.disabled = false;
                betInput.disabled = false;
                return;
            }

            // Aktualizacja salda
            animateBalance(balanceSpan, parseInt(balanceSpan.innerText), data.newBalance);

            // Pokazanie kości
            diceFinal.innerHTML = `${diceIcons[data.dice1]} ${diceIcons[data.dice2]}`;
            diceFinal.style.display = 'block';

            // Komunikat końcowy
            resultDiv.style.display = 'block';
            let resultHtml = `<div>Wyrzucono sumę:</div><div class="total-glow">${data.total}</div>`;

            if (data.isWin) {
                resultDiv.className = 'win';
                resultHtml += `+<b>${data.winAmount}</b> żetonów! 🎉`;
            } else {
                resultDiv.className = 'lose';
                resultHtml += `Pudło. Spróbuj znowu.`;
            }

            resultDiv.innerHTML = resultHtml;

        } catch (error) {
            console.error("Błąd kasyna", error);
            dicePlaceholder.classList.remove('shaking');
            alert("Błąd połączenia z serwerem.");
        } finally {
            // Odblokowanie UI
            rollBtn.disabled = false;
            betInput.disabled = false;
        }
    }

    // Funkcja do płynnej animacji licznika żetonów
    function animateBalance(obj, start, end) {
        let current = start;
        const range = end - start;
        if (range === 0) return;
        
        const duration = 1000; // 1 sekunda
        const stepTime = Math.abs(Math.floor(duration / range));
        const startTime = new Date().getTime();
        const endTime = startTime + duration;
        let timer;

        function run() {
            const now = new Date().getTime();
            const remaining = Math.max((endTime - now) / duration, 0);
            const value = Math.round(end - (remaining * range));
            obj.innerText = value;
            if (value == end) {
                clearInterval(timer);
            }
        }
        timer = setInterval(run, stepTime);
        run();
    }

    // Funkcja resetu
    async function resetBalance() {
        const response = await fetch('roll.php?reset=1');
        const data = await response.json();
        if(data.success) {
            const balanceSpan = document.getElementById('balance');
            animateBalance(balanceSpan, parseInt(balanceSpan.innerText), data.newBalance);
            document.getElementById('result').style.display = 'none';
            document.getElementById('dice-final').style.display = 'none';
        }
    }
</script>

</body>
</html>