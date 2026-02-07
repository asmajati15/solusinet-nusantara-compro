/**
 *
 * You can write your JS code here, DO NOT touch the default style file
 * because it will make it harder for you to update.
 *
 */
/**
 * Handle Error Request
 */
const handleErrorRequest = (errorResponse) => {
    if (!errorResponse.response) {
        // Handle cases where no response is received (e.g., network error, timeout)
        Swal.fire(
            "Error",
            "Terjadi kesalahan jaringan. Silakan coba lagi.",
            "error"
        );
        return false;
    }

    const response = errorResponse.response;

    if (response.status === 422) {
        const errors = response.data.errors;
        let errorMessages = [];

        // Handle both Laravel validation format and direct array format
        if (Array.isArray(errors)) {
            // Direct array format (from UserIntegrationService)
            errorMessages = errors;
        } else {
            // Laravel validation format
            $.each(errors, (field, error) => {
                if (Array.isArray(error)) {
                    errorMessages.push(error[0]);
                } else if (typeof error === "string") {
                    errorMessages.push(error);
                }
            });
        }

        // Show first error + indication of additional errors if any
        let displayMessage = errorMessages[0] || "Terjadi kesalahan validasi";
        if (errorMessages.length > 1) {
            displayMessage += ` dan ${errorMessages.length - 1} error lainnya`;
        }

        Swal.fire({
            title: "Validasi Error",
            html: `<div class="text-left">• ${displayMessage}</div>`,
            icon: "warning",
            confirmButtonText: "OK",
        });
    } else {
        const data = response.data;
        Swal.fire(
            "Error",
            data.message || "Terjadi kesalahan yang tidak diketahui.",
            "error"
        );
    }
};

window.showLoadingSwal = () => {
  Swal.fire({
      title: 'Please Wait',
      imageUrl: `${window.baseURL}/assets/img/loading_.gif`,
      allowOutsideClick: false,
      showCancelButton: false,
      showConfirmButton: false
  })
}

const actionPagination = (element, event, table) => {
  event.preventDefault();
  table.baseURL = element.getAttribute('href');
  table.loadDataTables();
};

const renderPagination = (links, $container) => {
//   console.log(links)
  linksHtml = `<ul class="pagination m-3">`;
  links.forEach(item => {
      linksHtml += `<li class="page-item ${item.active ? 'active' : ''} ${item.url == null ? 'disabled' : ''}">
          <a class="page-link" href="${item.url}" onclick="actionPagination(this, event, table)">${item.label}</a>
      </li>`;
  });
  linksHtml += '</ul>';

  $container.html(linksHtml);
};

const showPublishConfirmation = () => {
    return new Promise((resolve, reject) => {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Artikel akan diterbitkan ke halaman user!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, saya yakin!'
        }).then((result) => {
            return resolve({
                status: result.isConfirmed
            });
        })
    });
};

const showArchiveConfirmation = () => {
    return new Promise((resolve, reject) => {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Artikel akan diarsipkan dari halaman user!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, saya yakin!'
        }).then((result) => {
            return resolve({
                status: result.isConfirmed
            });
        })
    });
};

const showConfirmConfirmation = () => {
    return new Promise((resolve, reject) => {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Konfirmasi akan dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, saya yakin!'
        }).then((result) => {
            return resolve({
                status: result.isConfirmed
            });
        })
    });
};

const showDeactiveConfirmation = () => {
    return new Promise((resolve, reject) => {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Akun ini akan dinonaktifkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, saya yakin!'
        }).then((result) => {
            return resolve({
                status: result.isConfirmed
            });
        })
    });
};

const showActiveConfirmation = () => {
    return new Promise((resolve, reject) => {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Akun ini akan diaktifkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, saya yakin!'
        }).then((result) => {
            return resolve({
                status: result.isConfirmed
            });
        })
    });
};

const showDeleteConfirmation = () => {
    return new Promise((resolve, reject) => {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, saya yakin!'
        }).then((result) => {
            return resolve({
                status: result.isConfirmed
            });
        })
    });
};
