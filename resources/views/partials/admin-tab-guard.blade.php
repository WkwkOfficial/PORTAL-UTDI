<script>
  if (!sessionStorage.getItem('utdi_admin_tab_active')) {
    window.addEventListener('DOMContentLoaded', () => {
      const logoutForm = document.querySelector('form[action*="logout"]');
      if (logoutForm) {
        logoutForm.submit();
      }
    });
  }
</script>
