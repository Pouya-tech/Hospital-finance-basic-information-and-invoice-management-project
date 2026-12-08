/**
 * =================================================
 * Admin Custom JavaScript (Tabulator & Page Handlers)
 * =================================================
 */

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    // Global Table Search Filter Handler (if Data Tables page is active)
    const tableFilterInput = document.getElementById("table-filter");
    if (tableFilterInput && typeof table !== "undefined") {
        tableFilterInput.addEventListener("input", function (e) {
            const keyword = e.target.value.trim();
            if (keyword.length > 0) {
                table.setFilter([
                    { field: "name", type: "like", value: keyword },
                    { field: "email", type: "like", value: keyword }
                ]);
            } else {
                table.clearFilter();
            }
        });
    }

    // Export & Print Buttons Handlers for Tabulator
    const exportCsvBtn = document.getElementById("export-csv");
    if (exportCsvBtn && typeof table !== "undefined") {
        exportCsvBtn.addEventListener("click", () => table.download("csv", "users.csv"));
    }

    const exportJsonBtn = document.getElementById("export-json");
    if (exportJsonBtn && typeof table !== "undefined") {
        exportJsonBtn.addEventListener("click", () => table.download("json", "users.json"));
    }

    const printTableBtn = document.getElementById("print-table");
    if (printTableBtn && typeof table !== "undefined") {
        printTableBtn.addEventListener("click", () => table.print(false, true));
    }
});
