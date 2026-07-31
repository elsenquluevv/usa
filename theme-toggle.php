<style>
    /* Düymənin stili */
    .theme-switch-wrapper {
        display: flex;
        align-items: center;
    }

    .checkbox {
        opacity: 0;
        position: absolute;
    }

    .theme-label {
        background-color: #111;
        border-radius: 50px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px;
        position: relative;
        height: 24px;
        width: 48px;
        transform: scale(1.1);
        z-index: 100;
    }

    .theme-label .ball {
        background-color: #fff;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
        height: 20px;
        width: 20px;
        transition: transform 0.2s linear;
    }

    .checkbox:checked + .theme-label .ball {
        transform: translateX(24px);
    }

    .fa-moon { color: #f1c40f; font-size: 12px; }
    .fa-sun { color: #f39c12; font-size: 12px; }

    /* Dark Mode Rəngləri */
    body.dark {
        --white: #0f172a;
        --light: #1e293b;
        --border: #334155;
        --text-main: #f1f5f9;
        --dark: #050a18;
        background-color: #0f172a;
        color: #f1f5f9;
    }
    
    body {
        transition: background-color 0.3s linear, color 0.3s linear;
    }

    body.dark .logo-img {
        filter: brightness(0) invert(1);
    }
</style>

<div class="theme-switch-wrapper">
    <input type="checkbox" class="checkbox" id="chk" />
    <label class="theme-label" for="chk">
        <i class="fas fa-moon"></i>
        <i class="fas fa-sun"></i>
        <div class="ball"></div>
    </label>
</div>

<script>
    const chk = document.getElementById('chk');

    // Əgər head-dəki script artıq dark class-ını atıbsa, checkbox-u işarələ
    if (document.body.classList.contains('dark')) {
        chk.checked = true;
    }

    chk.addEventListener('change', () => {
        if (chk.checked) {
            document.body.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.body.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    });
</script>