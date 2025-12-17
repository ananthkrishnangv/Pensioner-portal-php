let currentFontSize = 16;
const defaultFontSize = 16;
const maxFontSize = 24;
const minFontSize = 12;

document.getElementById('fontIncrease').addEventListener('click', () => {
    if (currentFontSize < maxFontSize) {
        currentFontSize += 2;
        updateFontSize();
    }
});

document.getElementById('fontDecrease').addEventListener('click', () => {
    if (currentFontSize > minFontSize) {
        currentFontSize -= 2;
        updateFontSize();
    }
});

document.getElementById('fontReset').addEventListener('click', () => {
    currentFontSize = defaultFontSize;
    updateFontSize();
});

function updateFontSize() {
    document.body.style.fontSize = currentFontSize + 'px';
    localStorage.setItem('fontSize', currentFontSize);
}

const savedFontSize = localStorage.getItem('fontSize');
if (savedFontSize) {
    currentFontSize = parseInt(savedFontSize);
    updateFontSize();
}
