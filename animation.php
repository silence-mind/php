<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
body { background:#111; color:#0f0; font-family:monospace; height:100vh; margin:0 }
.ascii-animation { font-size:2vw; white-space:pre; text-align:center; }
</style>
</head>
<body>
    <div class="ascii-animation" id="ascii-hexdec"></div>
    <script>
        // Animation frames: each line is a pair of HEX and DEC values (ASCII)
        const hexdecFrames = [
`  0x41 (065)  0x42 (066)  0x43 (067)  0x44 (068)
    0x45 (069)  0x46 (070)  0x47 (071)  0x48 (072)
0x49 (073)  0x4A (074)  0x4B (075)  0x4C (076)
    0x4D (077)  0x4E (078)  0x4F (079)  0x50 (080)
        `,
`0x68 (104)  0x65 (101)  0x78 (120)  0x20 (032)
 0x64 (100)  0x65 (101)  0x63 (099)  0x20 (032)
   0x67 (103)  0x72 (114)  0x65 (101)  0x65 (101)
      0x6E (110)  0x20 (032)  0x41 (065)  0x53 (083)
        `,
`   0xFF (255)  0xAA (170)  0x33 (051)  0x77 (119)
  0xC0 (192)  0xDE (222)  0x00 (000)  0xB1 (177)
     0x10 (016)  0x99 (153)  0x48 (072)  0x2D (045)
        0x41 (065)  0x42 (066)  0x43 (067)  0x44 (068)
        `,
`01101000 65 588 0x1C 0x2D 0x0A
 0xC0 192 0xDE 222 0x12 018
    0xE9 233 0xA1 161 0x0B 011
       0x22 034 0x33 051 0x44 068
        `,
`    0x70 (112)  0x72 (114)  0x6F (111)  0x67 (103)
 0x72 (114)  0x61 (097)  0x6D (109)  0x6D (109)
    0x65 (101)  0x72 (114)  0x21 (033)  0x20 (032)
     0x67 (103)  0x72 (114)  0x65 (101)  0x65 (101)`
        ];
        let step = 0;
        const asciiBox = document.getElementById('ascii-hexdec');
        setInterval(() => {
            asciiBox.textContent = hexdecFrames[step % hexdecFrames.length];
            step++;
        }, 830);
    </script>
</body>
</html>
