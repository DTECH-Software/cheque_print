<?php

require 'auth.php';
require_once 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_submit'])) {
    $company_id = $_POST['company'];
    $customer_id = $_POST['customer'];
    $vou_description = $_POST['vou_description'];
    $voucher_no = $_POST['voucher_no'];
    $v_date = $_POST['v_date'];
    $cheque_no = $_POST['cheque_no'];
    $q_date = $_POST['q_date'];
    $invoice_data = json_decode($_POST['invoice_data'], true);

    $company_stmt = sqlsrv_query($conn, "SELECT company_name FROM companies WHERE id = ?", [$company_id]);
    $company_row = sqlsrv_fetch_array($company_stmt, SQLSRV_FETCH_ASSOC);
    $company_name = $company_row['company_name'];

    $customer_stmt = sqlsrv_query($conn, "SELECT customer_name FROM customers WHERE id = ?", [$customer_id]);
    $customer_row = sqlsrv_fetch_array($customer_stmt, SQLSRV_FETCH_ASSOC);
    $customer_name = $customer_row['customer_name'];

    sqlsrv_query($conn, "INSERT INTO vouchers (company, customer, vou_description, voucher_no, v_date, cheque_no, q_date) VALUES (?, ?, ?, ?, ?, ?, ?)", [
        $company_name, $customer_name, $vou_description, $voucher_no, $v_date, $cheque_no, $q_date
    ]);

    foreach ($invoice_data as $invoice) {
        sqlsrv_query($conn, "INSERT INTO invoices (voucher_no, invo_date, invo_no, description, amount) VALUES (?, ?, ?, ?, ?)", [
            $voucher_no, $invoice['invo_date'], $invoice['invo_no'], $invoice['description'], $invoice['amount']
        ]);
    }

    exit(json_encode(['status' => 'success', 'voucher_no' => $voucher_no]));
}

$company_result = sqlsrv_query($conn, "SELECT id, company_name FROM companies ORDER BY id ASC");
$customer_result = sqlsrv_query($conn, "SELECT id, customer_name FROM customers ORDER BY id ASC");

$voucherResult = sqlsrv_query($conn, "SELECT MAX(voucher_no) AS max_voucher FROM vouchers");
$voucherRow = sqlsrv_fetch_array($voucherResult, SQLSRV_FETCH_ASSOC);
$nextVoucherNo = $voucherRow['max_voucher'] + 1 ?: 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Voucher Entry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pap6rGdGc7Zp2DJIBLZK6+fG1fZ8RP7kby0cZlLBIV3tK0N5IS+vK0vClbJt5IfZf1F8D2XgBBybc1Lv8kSCVw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
    .small-row td {
      padding: 0.25rem;
      font-size: 0.85rem;
      border: none;
    }
  </style>
  

</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-5">
  <form method="post" id="voucherForm">
    <input type="hidden" name="ajax_submit" value="1" />
    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Company</label>
      <div class="col-sm-4">
        <select name="company" class="form-select form-select-sm" required>
          <option value="" disabled selected>--</option>
          <?php while ($row = sqlsrv_fetch_array($company_result, SQLSRV_FETCH_ASSOC)): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['company_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Customer</label>
      <div class="col-sm-4">
        <select name="customer" class="form-select form-select-sm" required>
          <option value="" disabled selected>--</option>
          <?php while ($row = sqlsrv_fetch_array($customer_result, SQLSRV_FETCH_ASSOC)): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['customer_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Voucher No</label>
      <div class="col-sm-4">
        <input type="text" name="voucher_no" class="form-control form-control-sm" value="<?= $nextVoucherNo ?>" readonly />
      </div>
      <label class="col-sm-2 col-form-label">Date</label>
      <div class="col-sm-4">
        <input type="date" name="v_date" class="form-control form-control-sm w-50" required />
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Cheque No</label>
      <div class="col-sm-4">
        <input type="text" name="cheque_no" class="form-control form-control-sm" />
      </div>
      <label class="col-sm-2 col-form-label">Date</label>
      <div class="col-sm-4">
        <input type="date" name="q_date" class="form-control form-control-sm w-50" required />
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-sm-2 col-form-label">Description</label>
      <div class="col-sm-4">
        <input type="text" name="vou_description" class="form-control form-control-sm" maxlength="200" required />
      </div>
    </div>

    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <td>Invoice Date</td>
          <td>Invoice No</td>
          <td>Description</td>
          <td>Amount</td>
          <td></td>
        </tr>
      </thead>
      <tbody id="inputRow">
        <tr>
          <td><input type="date" class="form-control form-control-sm" name="invo_date" /></td>
          <td><input type="text" class="form-control form-control-sm" name="invo_no" /></td>
          <td><input type="text" class="form-control form-control-sm" name="description" /></td>
          <td><input type="number" class="form-control form-control-sm amount" name="amount" /></td>
          <td><button id="addRow" class="btn btn-success btn-sm">+</button></td>
        </tr>
      </tbody>
      <tbody id="dataRows"></tbody>
      <tfoot>
        <tr>
          <td colspan="3" class="text-end fw-bold">Total</td>
          <td colspan="2" id="totalAmount">0.00</td>
        </tr>
      </tfoot>
    </table>

<div class="d-flex justify-content-end gap-2">
  <button type="button" class="btn btn-sm" style="background-color: #93c5fd; display: none;" id="1Btn">Cheque</button>
  <button type="button" class="btn btn-sm" style="background-color: #a5b4fc; display: none;" id="2Btn">Voucher</button>
  <button type="button" class="btn btn-sm" style="background-color: #86efac; display: none;" id="3Btn">New Voucher</button>
</div>




    <div class="text-end">
      <button type="submit" class="btn btn-primary" id="submitBtn">Save</button>
    </div>

    <input type="hidden" name="invoice_data" id="invoice_data" />
  </form>
</div>

<?php include 'footer.php'; ?>

<script>
  const addBtn = document.getElementById('addRow');
  const inputRow = document.querySelector('#inputRow tr');
  const dataRows = document.getElementById('dataRows');
  const totalAmount = document.getElementById('totalAmount');


  //window.addEventListener('DOMContentLoaded', () => {
  //  document.getElementById('3Btn').style.display = 'none';
  //});


  document.getElementById("1Btn").addEventListener("click", function () {
    const voucherNo = document.querySelector('input[name="voucher_no"]').value;
    window.open("generate_cheque.php?voucher_no=" + encodeURIComponent(voucherNo), "_blank");
});

document.getElementById("2Btn").addEventListener("click", function () {
  const voucherNo = document.querySelector('input[name="voucher_no"]').value;
  window.open("generate_vou.php?voucher_no=" + encodeURIComponent(voucherNo), "_blank");
});

document.getElementById("3Btn").addEventListener("click", function () {
  location.reload();
});



  addBtn.addEventListener('click', (e) => {
    e.preventDefault();
    const inputs = inputRow.querySelectorAll('input');
    const date = inputs[0].value;
    const no = inputs[1].value;
    const desc = inputs[2].value;
    const amt = parseFloat(inputs[3].value) || 0;

    if (!date || !no || !desc || amt <= 0) return;

    const newRow = document.createElement('tr');
    newRow.classList.add('small-row');
    newRow.innerHTML = `
      <td>${date}</td>
      <td>${no}</td>
      <td>${desc}</td>
      <td>${amt.toFixed(2)}</td>
      <td><button class="btn btn-danger btn-sm remove-row">&minus;</button></td>
    `;

    newRow.querySelector('.remove-row').addEventListener('click', () => {
      newRow.remove();
      updateTotal();
    });

    dataRows.appendChild(newRow);
    updateTotal();

    inputs.forEach(i => i.value = '');
  });

  function updateTotal() {
    let total = 0;
    dataRows.querySelectorAll('tr').forEach(row => {
      total += parseFloat(row.children[3].textContent) || 0;
    });
    totalAmount.textContent = total.toFixed(2);
  }

  function showFinalButtons() {
    document.getElementById('1Btn').style.display = 'inline-block';
    document.getElementById('2Btn').style.display = 'inline-block';
    document.getElementById('3Btn').style.display = 'inline-block';
  }

  document.getElementById('voucherForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const invoiceRows = [];
    dataRows.querySelectorAll('tr').forEach(row => {
      const cells = row.children;
      invoiceRows.push({
        invo_date: cells[0].textContent,
        invo_no: cells[1].textContent,
        description: cells[2].textContent,
        amount: parseFloat(cells[3].textContent)
      });
    });

    if (invoiceRows.length === 0) {
      alert("Please add at least one invoice.");
      return;
    }

    document.getElementById('invoice_data').value = JSON.stringify(invoiceRows);

    const form = e.target;
    const formData = new FormData(form);
    const submitBtn = document.getElementById('submitBtn');
    //const actionBtns = document.getElementById('actionButtons');

    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';

    try {
      const response = await fetch("", {
        method: "POST",
        body: formData
      });

      const result = await response.json();

      alert('Voucher ' + result.voucher_no + ' saved successfully.');

      // Disable inputs and selects
      [...form.elements].forEach(el => {
        if (el.name !== 'ajax_submit' && el.type !== 'hidden') {
          if (el.tagName === 'SELECT') el.disabled = true;
          else el.readOnly = true;
        }
      });

      // Disable add/remove buttons
      addBtn.disabled = true;
      document.querySelectorAll('.remove-row').forEach(btn => btn.disabled = true);

      // Hide Print button, show others
      submitBtn.classList.add('d-none');
      //actionBtns.classList.remove('d-none');

    } catch (err) {
      alert(err);
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Save';
    }
    showFinalButtons();
  });
</script>


</body>
</html>
