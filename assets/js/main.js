 function calculateSalary() {
            const baseSalary = parseFloat(document.getElementById('baseSalary').value) || 0;
            const empType = document.getElementById('empType').value;
            let calculatedSalary = 0;

            if (empType === 'Full-time') {
                calculatedSalary = baseSalary;
            } else if (empType === 'Part-time') {
                calculatedSalary = baseSalary * 0.5;
            } else if (empType === 'Contract') {
                calculatedSalary = baseSalary * 0.8;
            }

            document.getElementById('calculatedSalary').value = calculatedSalary.toFixed(2);
        }



document.addEventListener('DOMContentLoaded', () => {
  const searchBox = document.getElementById('searchBox');
  const empTableBody = document.getElementById('empTableBody');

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
});
