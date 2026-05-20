function toggleTheme(e) {
    if (e.target.checked) {
        document.documentElement.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
    } else {
        document.documentElement.setAttribute('data-theme', 'light');
        localStorage.setItem('theme', 'light');
    }    
}

document.addEventListener('DOMContentLoaded', () => {
    const toggleSwitch = document.querySelector('.theme-switch input[type="checkbox"]');
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme) {
        document.documentElement.setAttribute('data-theme', currentTheme);
        if (toggleSwitch && currentTheme === 'dark') {
            toggleSwitch.checked = true;
        }
    }
    
    if (toggleSwitch) {
        toggleSwitch.addEventListener('change', toggleTheme, false);
    }
    
    // Background Music
    const bgMusic = document.getElementById('bgMusic');
    const musicToggle = document.getElementById('musicToggle');
    
    if (bgMusic && musicToggle) {
        const musicEnabled = localStorage.getItem('musicEnabled') === 'true';
        musicToggle.checked = musicEnabled;

        if (musicEnabled) {
            bgMusic.play().catch(e => console.log('Autoplay prevented'));
        }

        musicToggle.addEventListener('change', function() {
            if (this.checked) {
                bgMusic.play();
                localStorage.setItem('musicEnabled', 'true');
            } else {
                bgMusic.pause();
                localStorage.setItem('musicEnabled', 'false');
            }
        });
    }
});
