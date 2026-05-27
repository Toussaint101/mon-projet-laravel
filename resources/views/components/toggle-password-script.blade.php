<script>
    function toggleVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const iconOpen = document.getElementById(iconId + '-open');
        const iconClosed = document.getElementById(iconId + '-closed');

        if (input.type === 'password') {
            input.type = 'text';
            iconOpen.classList.add('hidden');
            iconClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            iconOpen.classList.remove('hidden');
            iconClosed.classList.add('hidden');
        }
    }
</script>
