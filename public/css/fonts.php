<?php
header("Content-type: text/css; charset=utf-8")
?>
/* Polices Idem (fontes variables). Licence : assets/fonts/OFL.txt */
@font-face {
    font-family: 'Idem Display';
    src: url("../assets/fonts/IdemDisplay-VF.woff2") format('woff2');
    font-weight: 300 900;
    font-style: normal;
    font-display: swap;
}

@font-face {
    font-family: 'Idem Display';
    src: url("../assets/fonts/IdemDisplay-Italic-VF.woff2") format('woff2');
    font-weight: 300 900;
    font-style: italic;
    font-display: swap;
}

@font-face {
    font-family: 'Idem Text';
    src: url("../assets/fonts/IdemText-VF.woff2") format('woff2');
    font-weight: 300 700;
    font-style: normal;
    font-display: swap;
}

@font-face {
    font-family: 'Idem Text';
    src: url("../assets/fonts/IdemText-Italic-VF.woff2") format('woff2');
    font-weight: 300 700;
    font-style: italic;
    font-display: swap;
}

@font-face {
    font-family: 'Idem Mono';
    src: url("../assets/fonts/IdemMono-VF.woff2") format('woff2');
    font-weight: 300 700;
    font-style: normal;
    font-display: swap;
}

@font-face {
    font-family: 'Idem Mono';
    src: url("../assets/fonts/IdemMono-Italic-VF.woff2") format('woff2');
    font-weight: 300 700;
    font-style: italic;
    font-display: swap;
}

:root {
    --font-display: 'Idem Display', system-ui, sans-serif;
    --font-text: 'Idem Text', system-ui, sans-serif;
    --font-mono: 'Idem Mono', ui-monospace, monospace;
}

body,
input,
button,
select,
textarea {
    font-family: var(--font-text);
    font-size: inherit;
}

h1,
h2,
h3,
h4,
h5,
h6 {
    font-family: var(--font-display);
}

code,
kbd,
pre,
samp {
    font-family: var(--font-mono);
}

::selection {
    background-color: rgba(90, 150, 220, 0.3);
}