function calculateGrossSalary() {
    let base = parseFloat(document.getElementById("basicSalary").value);

    if (!base || base <= 0) {
        document.getElementById("grossSalaryOutput").value = "";
        return;
    }

    let hra = base * 0.20;
    let allowance = base * 0.10;
    let gross = base + hra + allowance;

    document.getElementById("grossSalaryOutput").value = gross.toFixed(2);
}

document.addEventListener('DOMContentLoaded', () => {
    const searchBox = document.getElementById('searchBox');
    const empTableBody = document.getElementById('empTableBody');

    if (searchBox) {
        searchBox.addEventListener('keyup', () => {
            const query = searchBox.value.trim();
    
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "searchEmp.php?q=" + encodeURIComponent(query), true);
    
            xhr.onload = function () {
                if (xhr.status === 200) {
                    empTableBody.innerHTML = xhr.responseText;
                }
            };
    
            xhr.send();
        });
    }
});

// FORM VALIDATION
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", function (e) {
            const base = document.getElementById("basicSalary").value;
            const gross = document.getElementById("grossSalaryOutput").value;

            if (base === "" || parseFloat(base) <= 0) {
                e.preventDefault();
                alert("Enter valid Basic Salary");
                return;
            }

            if (gross === "") {
                calculateGrossSalary();
            }
        });
    }
});
