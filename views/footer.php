    </div>
  </div>

  <!-- jQuery & DataTables with Bootstrap 5 + Excel Export -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/3.1.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.html5.min.js"></script>

  <!-- JavaScript for Bootstrap Validation, DataTables & BFCache Protection -->
  <script>
    (function () {
      'use strict';

      // Reload if restored from browser Back-Forward Cache so logged-out sessions redirect to login
      window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
          window.location.reload();
        }
      });

      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();

    $(document).ready(function () {
      $('.datatable').each(function () {
        $(this).DataTable({
          pageLength: 10,
          layout: {
            top2End: {
              buttons: [
                {
                  extend: 'excelHtml5',
                  text: '<i class="bi bi-file-earmark-excel me-1"></i>Export to Excel',
                  className: 'btn btn-success btn-sm',
                  exportOptions: {
                    columns: ':not(.no-export)'
                  }
                }
              ]
            },
            topStart: 'pageLength',
            topEnd: 'search'
          },
          columnDefs: [
            { orderable: false, targets: 'no-sort' }
          ]
        });
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
