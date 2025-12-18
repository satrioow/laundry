<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Web3 Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-glass sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php" style="color: var(--text-main);">
                <div class="rounded-circle me-2 d-flex justify-content-center align-items-center" style="width:32px; height:32px; background: var(--primary-glow);">
                    <i class="fas fa-bolt text-white" style="font-size: 0.8rem;"></i>
                </div>
                LAUNDRY<span class="fw-light opacity-50 ms-1">WEB3</span>
            </a>
            
            <div class="d-flex align-items-center gap-2">
                <a href="index.php" class="btn btn-sm btn-outline-secondary border-0" style="color: var(--text-main);">Dashboard</a>
                <a href="index.php?act=laporan" class="btn btn-sm btn-outline-secondary border-0" style="color: var(--text-main);">Laporan</a>
                <button class="btn-theme ms-2" onclick="toggleTheme()" id="themeBtn"><i class="fas fa-moon"></i></button>
            </div>
        </div>
    </nav>
    
    <div class="container pb-5">
        <?php include($view); ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>

    <script>
        // 1. Init 3D Tilt Effect
        VanillaTilt.init(document.querySelectorAll(".glass-tilt"), {
            max: 10, speed: 400, glare: true, "max-glare": 0.2, scale: 1.02
        });

        // 2. Logic Dark/Light Mode
        const html = document.documentElement;
        const icon = document.querySelector('#themeBtn i');
        const savedTheme = localStorage.getItem('theme') || 'dark';
        applyTheme(savedTheme);

        function toggleTheme() {
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            localStorage.setItem('theme', next);
        }

        function applyTheme(theme) {
            html.setAttribute('data-theme', theme);
            icon.className = theme === 'dark' ? 'fas fa-moon' : 'fas fa-sun';
        }
    </script>
</body>
</html>