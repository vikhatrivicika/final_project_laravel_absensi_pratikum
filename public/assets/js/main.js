/**
 * FINAL PROJECT
 */
(function () {
    "use strict";

    /**
     * Easy selector helper function
     */
    const select = (el, all = false) => {
        el = el.trim()
        if (all) {
            return [...document.querySelectorAll(el)]
        } else {
            return document.querySelector(el)
        }
    }

    /**
     * Easy event listener function
     */
    const on = (type, el, listener, all = false) => {
        if (all) {
            select(el, all).forEach(e => e.addEventListener(type, listener))
        } else {
            select(el, all).addEventListener(type, listener)
        }
    }

    /**
     * Easy on scroll event listener
     */
    const onscroll = (el, listener) => {
        el.addEventListener('scroll', listener)
    }

    /**
     * Sidebar toggle
     */
    if (select('.toggle-sidebar-btn')) {
        on('click', '.toggle-sidebar-btn', function (e) {
            select('body').classList.toggle('toggle-sidebar')
        })
    }

    /**
     * Back to top button
     */
    let backtotop = select('.back-to-top')
    if (backtotop) {
        const toggleBacktotop = () => {
            if (window.scrollY > 100) {
                backtotop.classList.add('active')
            } else {
                backtotop.classList.remove('active')
            }
        }
        window.addEventListener('load', toggleBacktotop)
        onscroll(document, toggleBacktotop)
    }

    /**
     * Initiate Bootstrap validation check
     */
    var needsValidation = document.querySelectorAll('.needs-validation')

    Array.prototype.slice.call(needsValidation)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })

})();

function myFunction(index) {
    // Declare variables
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("search");
    filter = input.value.toUpperCase();
    table = document.getElementById("tabel_search");
    tr = table.getElementsByTagName("tr");

    // Loop through all table rows, and hide those who don't match the search query
    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[index];
        if (td) {
            txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

//INPUT TYPE NUMBER
document.querySelectorAll('input[type="number"]').forEach(input => {
    input.oninput = () => {
        if (input.value.length > input.maxLength) input.value = input.value.slice(0, input.maxLength);
    }
})

// oTable = $('#tabel_search').DataTable({
//     "searching": true,
//     "dom": '<"row"<"col"t>><"row"<"col text-center m-3"p>>',
//     columnDefs: [{className: "dt-head-center", targets: "_all"}],
//     language: {
//         sSearchPlaceholder: "Search",
//         "emptyTable": "Tidak ada data yang tersedia pada tabel ini",
//         "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
//         "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
//         "infoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
//         "lengthMenu": "Tampilkan _MENU_ entri",
//         "loadingRecords": "Sedang memuat...",
//         "processing": "Sedang memproses...",
//         "search": "",
//         "zeroRecords": "Tidak ditemukan data yang sesuai",
//         "thousands": "'",
//         "paginate": {
//             "first": "Pertama",
//             "last": "Terakhir",
//             "next": "Selanjutnya",
//             "previous": "Sebelumnya"
//         },
//     }
// });
// $('#search').keyup(function () {
//     oTable.search($(this).val()).draw();
// });