<script>
    (function () {
        try {
            if (!window.sessionStorage.getItem('finora.splash.seen')) {
                document.documentElement.setAttribute('data-finora-splash', 'show');
            }
        } catch (error) {
            document.documentElement.setAttribute('data-finora-splash', 'show');
        }
    })();
</script>
<noscript>
    <style>#finora-splash { display: none !important; }</style>
</noscript>
