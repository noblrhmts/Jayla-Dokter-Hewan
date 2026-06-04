$(document).ready(function() {
    // 1. Membuat variabel bahasa Indonesia agar bisa dipakai di semua tabel
    var langIndo = {
        "emptyTable": "Tidak ada data yang tersedia pada tabel ini",
        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
        "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
        "infoFiltered": "(disaring dari _MAX_ total entri)",
        "lengthMenu": "Tampilkan _MENU_ entri",
        "loadingRecords": "Sedang memuat...",
        "processing": "Sedang memproses...",
        "search": "Cari:",
        "zeroRecords": "Tidak ditemukan data yang sesuai",
        "paginate": {
            "first": "Pertama",
            "last": "Terakhir",
            "previous": "<i class='mdi mdi-chevron-left'>",
            "next": "<i class='mdi mdi-chevron-right'>"
        }
    };

    $("#basic-datatable").DataTable({
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    });

    // 2. Ini adalah tabel utama Anda (datatable-buttons)
    var a = $("#datatable-buttons").DataTable({
        lengthChange: !1,
        // Mengubah teks tombol di sini
        buttons: [
            { extend: "copy", className: "btn-light", text: "Salin" },
            { extend: "print", className: "btn-light", text: "Cetak" },
            { extend: "pdf", className: "btn-light", text: "PDF" }
        ],
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    });

    $("#selection-datatable").DataTable({
        select: { style: "multi" },
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    });

    $("#key-datatable").DataTable({
        keys: !0,
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    });

    a.buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)");

    $("#alternative-page-datatable").DataTable({
        pagingType: "full_numbers",
        language: langIndo, // Ditambahkan bahasa
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    });

    $("#scroll-vertical-datatable").DataTable({
        scrollY: "350px",
        scrollCollapse: !0,
        paging: !1,
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    });

    $("#scroll-horizontal-datatable").DataTable({
        scrollX: !0,
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    });

    $("#complex-header-datatable").DataTable({
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        },
        columnDefs: [{ visible: !1, targets: -1 }]
    });

    $("#row-callback-datatable").DataTable({
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        },
        createdRow: function(a, e, i) {
            15e4 < +e[5].replace(/[\$,]/g, "") && $("td", a).eq(5).addClass("text-danger")
        }
    });

    $("#state-saving-datatable").DataTable({
        stateSave: !0,
        language: langIndo,
        drawCallback: function() {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
        }
    })
});
