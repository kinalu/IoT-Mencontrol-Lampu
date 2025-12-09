<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Home - LED Control</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #121212; /* dark mode */
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    .title {
        font-size: 32px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #ffffff;
    }

    .smart-card {
        background: #1f1f1f;
        border-radius: 18px;
        padding: 20px;
        transition: 0.3s;
        box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }

    .smart-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.5);
    }

    .lamp-icon {
        font-size: 50px;
        color: #555;
        transition: all 0.5s ease;
    }

    .lamp-on {
        color: #ffd54f;
        text-shadow: 0 0 15px #ffd54f, 0 0 30px #ffd54f;
        animation: glow 1.5s infinite alternate;
    }

    @keyframes glow {
        from { text-shadow: 0 0 15px #ffd54f, 0 0 30px #ffd54f; transform: scale(1); }
        to { text-shadow: 0 0 25px #fff176, 0 0 50px #ffd54f; transform: scale(1.1); }
    }

    /* LED ON/OFF buttons dark style */
    .btn-toggle {
        width: 70px;
        border-radius: 25px;
        padding: 6px 0;
        font-weight: 600;
        border: none;
        color: #fff;
        background-color: #2c2c2c;
        transition: 0.3s;
        margin: 0 5px;
    }

    /* ON button hover always active */
    .btn-toggle.on {
        box-shadow: 0 0 8px 2px #00ff00;
    }
    .btn-toggle.on:hover {
        background-color: #28a745;
        box-shadow: 0 0 18px 6px #00ff00;
        transform: scale(1.05);
    }

    /* OFF button hover always active */
    .btn-toggle.off {
        box-shadow: 0 0 8px 2px #ff69b4;
    }
    .btn-toggle.off:hover {
        background-color: #ff4d98;
        box-shadow: 0 0 18px 6px #ff69b4;
        transform: scale(1.05);
    }

    /* Footer buttons ALL ON/OFF */
    .footer-btn {
        padding: 14px 30px;
        font-size: 18px;
        border-radius: 25px;
        font-weight: 600;
        border: none;
        color: #fff;
        transition: 0.3s;
        box-shadow: 0 0 10px rgba(0,0,0,0.5);
        background-color: #2c2c2c;
        margin: 5px;
    }

    .footer-btn.on {
        box-shadow: 0 0 15px 2px #00bfff;
    }

    .footer-btn.on:hover {
        box-shadow: 0 0 25px 4px #00bfff;
        transform: scale(1.05);
    }

    .footer-btn.off {
        box-shadow: 0 0 15px 2px #ff4d4d;
    }

    .footer-btn.off:hover {
        box-shadow: 0 0 25px 4px #ff4d4d;
        transform: scale(1.05);
    }
</style>
</head>

<body>

<div class="container mt-4">
    <h2 class="text-center title mb-4">Smart Home Lighting</h2>

    <div class="row">
        @for($i = 1; $i <= 6; $i++)
        <div class="col-md-4 mb-4">
            <div class="smart-card text-center">
                <div class="lamp-icon mb-2" id="lamp-{{ $i }}">💡</div>
                <h5 class="mb-3">LED {{ $i }}</h5>
                <button class="btn btn-toggle on" onclick="toggleLED({{ $i }}, true)">ON</button>
                <button class="btn btn-toggle off" onclick="toggleLED({{ $i }}, false)">OFF</button>
            </div>
        </div>
        @endfor
    </div>

    <hr class="border-secondary my-4">

    <div class="text-center">
        <button class="footer-btn on" onclick="toggleAll(true)">Turn ALL ON</button>
        <button class="footer-btn off" onclick="toggleAll(false)">Turn ALL OFF</button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleLED(id, state) {
        const lamp = document.getElementById(`lamp-${id}`);
        if(state) {
            lamp.classList.add('lamp-on');
        } else {
            lamp.classList.remove('lamp-on');
        }

        fetch(`/led/${id}/${state ? 'on' : 'off'}`, { method: 'GET' })
            .catch(err => console.error(err));
    }

    function toggleAll(state) {
        for(let i = 1; i <= 6; i++) {
            toggleLED(i, state);
        }

        fetch(`/led/auto/${state ? 'on' : 'off'}`, { method: 'GET' })
            .catch(err => console.error(err));
    }
</script>

</body>
</html>
