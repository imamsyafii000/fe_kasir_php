// ===============================
// APP.JS - GLOBAL SCRIPT
// ===============================

// konfirmasi sebelum hapus data
function confirmDelete(message = "Yakin ingin menghapus data ini?") {
    return confirm(message);
}

// ===============================
// ALERT HELPER
// ===============================
function showAlert(type, message) {
    const alertBox = document.createElement("div");
    alertBox.className = `alert alert-${type} alert-dismissible fade show`;
    alertBox.role = "alert";
    alertBox.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.prepend(alertBox);

    setTimeout(() => {
        alertBox.remove();
    }, 4000);
}

// ===============================
// FORMAT RUPIAH
// ===============================
function formatRupiah(number) {
    return "Rp " + new Intl.NumberFormat("id-ID").format(number);
}

// ===============================
// AUTO CLOSE ALERT (PHP FLASH)
// ===============================
document.addEventListener("DOMContentLoaded", () => {
    const alerts = document.querySelectorAll(".alert-auto-close");
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.remove("show");
            alert.classList.add("hide");
        }, 3000);
    });
});

// ===============================
// FORM SUBMIT LOADING
// ===============================
document.addEventListener("submit", function (e) {
    const form = e.target;
    if (form.classList.contains("with-loading")) {
        const btn = form.querySelector("button[type='submit']");
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = "Processing...";
        }
    }
});

// ===============================
// LOGOUT CONFIRM
// ===============================
const logoutBtn = document.querySelector("a[href='logout.php']");
if (logoutBtn) {
    logoutBtn.addEventListener("click", function (e) {
        if (!confirm("Yakin ingin logout?")) {
            e.preventDefault();
        }
    });
}
