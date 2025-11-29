// Script sederhana untuk konfirmasi hapus
function confirmDelete() {
    return confirm("Apakah Anda yakin ingin menghapus data ini?");
}

// Contoh chart penjualan (Chart.js)
document.addEventListener("DOMContentLoaded", function() {
    if (document.getElementById("chartPenjualan")) {
        var ctx = document.getElementById("chartPenjualan").getContext("2d");
        var chart = new Chart(ctx, {
            type: "bar",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May"],
                datasets: [{
                    label: "Jumlah Penjualan",
                    data: [5, 8, 6, 10, 7],
                    backgroundColor: "rgba(0, 123, 255, 0.6)"
                }]
            }
        });
    }
});