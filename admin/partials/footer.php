<script>
document.addEventListener('DOMContentLoaded', function () {
    const profileDropdown = document.getElementById('profileDropdown');
    const profileMenu = document.getElementById('profileMenu');

    if (profileDropdown && profileMenu) {
        profileDropdown.addEventListener('click', function (e) {
            e.stopPropagation();

            const isShown = profileMenu.classList.contains('show');
            profileMenu.classList.toggle('show');
            profileDropdown.setAttribute('aria-expanded', isShown ? 'false' : 'true');
        });

        document.addEventListener('click', function (e) {
            if (!profileDropdown.contains(e.target) && !profileMenu.contains(e.target)) {
                profileMenu.classList.remove('show');
                profileDropdown.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
</script>
</body>
</html>