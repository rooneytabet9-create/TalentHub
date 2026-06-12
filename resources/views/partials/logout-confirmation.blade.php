<script>
  document.addEventListener('DOMContentLoaded', function () {
    function attachLogoutConfirmation() {
      document.querySelectorAll('form[action="{{ route('logout') }}"] .logout-button').forEach(function (button) {
        button.addEventListener('click', function (event) {
          event.preventDefault();
          var form = this.closest('form');
          if (!form) {
            return;
          }

          Swal.fire({
            title: 'Ready to leave?',
            text: 'You will be logged out and returned to the login screen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Log out',
            cancelButtonText: 'Stay signed in',
            reverseButtons: true,
            customClass: {
              confirmButton: 'button-logout-confirm',
              cancelButton: 'button-secondary'
            }
          }).then(function (result) {
            if (result.isConfirmed) {
              form.submit();
            }
          });
        });
      });
    }

    if (typeof Swal === 'undefined') {
      var script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
      script.onload = attachLogoutConfirmation;
      document.head.appendChild(script);
    } else {
      attachLogoutConfirmation();
    }
  });
</script>
