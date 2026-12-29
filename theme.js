// Tema biru Book Class (dipakai login.php, admin.php, user.php). Dimuat SETELAH script Tailwind CDN.
tailwind.config = {
    theme: {
        extend: {
            colors: {
                // Palet "slate" dibuat kebiruan agar seluruh antarmuka bernuansa biru
                slate: {
                    50:'#f3f8ff', 100:'#e7f0ff', 200:'#d3e3fb', 300:'#b3cdf3', 400:'#7f9fcb',
                    500:'#52709b', 600:'#3b5b88', 700:'#2a4670', 800:'#1b3460', 900:'#0f2349', 950:'#08163a'
                },
                brand: {
                    50:'#eff6ff', 100:'#dbeafe', 200:'#bfdbfe', 300:'#93c5fd', 400:'#60a5fa',
                    500:'#3b82f6', 600:'#2563eb', 700:'#1d4ed8', 800:'#1e40af', 900:'#1e3a8a'
                }
            },
            fontFamily: { sans: ['Inter', 'sans-serif'] },
            boxShadow: {
                soft: '0 10px 30px -12px rgba(37,99,235,.28)',
                glow: '0 10px 26px -8px rgba(14,165,233,.5)'
            }
        }
    }
};
