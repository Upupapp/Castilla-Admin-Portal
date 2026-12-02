/*
 * Loading screen (x-ui.loading-screen), run in <head> before the page paints:
 * after the first page of a browser session, mark the page booted so it shows
 * only the thin bar along the top, not the full splash. A file rather than an
 * inline script: the pages carry no inline scripts.
 */
try {
    if (sessionStorage.getItem('cst_booted')) document.documentElement.classList.add('cst-booted');
} catch (e) { /* storage blocked: the splash shows, then lifts as usual */ }
