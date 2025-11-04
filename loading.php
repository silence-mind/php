<!-- Cleaned ASCII Loading Overlay -->
<style>
#loading-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100vw; height: 100vh;
    background: #000;
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    pointer-events: none;
    transition: opacity 0.3s;
    opacity: 1;
}

#loading-overlay.visible {
    display: flex;
    pointer-events: auto;
    opacity: 1;
}

#loading-overlay.fade-out {
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.45s;
}

.loading-ascii {
    color: #00ff41;
    font-family: 'Courier New', Courier, monospace;
    font-size: 2.2vw;
    white-space: pre;
    text-shadow: 0 0 7px #00ff4166, 0 0 2px #02fc2f;
    animation: code-flicker 1.03s linear infinite alternate;
    max-width: 92vw;
    overflow: hidden;
    user-select: none;
    text-align: center;
}

@keyframes code-flicker {
  60% { opacity: 0.82; }
  90% { opacity: 1; }
  100% { opacity: 0.9; filter: blur(0.5px); }
}

@media (max-width: 600px) {
    .loading-ascii { font-size: 4vw; }
}
</style>

<div id="loading-overlay">
  <div class="loading-ascii" aria-label="Loading...">
    <pre id="ascii-anim">01010101 01001001 10101001</pre>
  </div>
</div>

<script>
// Animated ASCII rain effect
const asciiFrames = [
`01010101 01001001 10101001
  00110100 10101001 01011010
    01001001 10110110 01100111
      10101001 01010101 11001100
        11100101 10011010
      01001010 10100101 1001
    01011100 10101101 0011
  10100101 10011010 0101
01000110 10011001 1010`,
`10101010 10110100 01101101
  00110110 11010101 01010101
    10010110 01011010 10110111
      01100101 01010101 10001100
        10011011 10101010
      01011110 00110110 1110
    10010101 01010110 1001
  11001100 01101101 0110
10011001 01101010 1011`,
`10011011 01101111 11010101
  10110101 01011101 01011101
    11001101 01110110 01101101
      10101010 01101001 01101010
        10010110 10100110
      01010101 11001101 1001
    10110110 01011011 0111
  11101101 10101001 0101
01110110 10101001 1100`
];

let frame = 0;
const ascii = document.getElementById('ascii-anim');
setInterval(() => {
  ascii.textContent = asciiFrames[frame % asciiFrames.length];
  frame++;
}, 560);

// Optional page navigation loader behavior
(function() {
  const overlay = document.getElementById('loading-overlay');

  function showLoader() {
    overlay.classList.add('visible');
  }

  function hideLoader() {
    overlay.classList.remove('visible', 'fade-out');
    overlay.style.display = '';
  }

  document.addEventListener('click', function(e) {
    let node = e.target;
    while (node && node !== document.body) {
      if (node.tagName === 'A' && node.href && !node.hasAttribute('target') && !node.href.startsWith('javascript')) {
        if (node.getAttribute('href').charAt(0) === '#') break;
        showLoader();
        break;
      }
      node = node.parentNode;
    }
  }, true);

  document.addEventListener('submit', () => showLoader(), true);

  window.addEventListener('pageshow', hideLoader);
  window.addEventListener('DOMContentLoaded', hideLoader);
  window.addEventListener('load', () => {
    if (overlay.classList.contains('visible')) {
      overlay.classList.add('fade-out');
      setTimeout(hideLoader, 2000);
    }
  });
})();
</script>
