<?php
if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;

$quotation_table = $wpdb->prefix . 'cizic_quotations';

$last_no = $wpdb->get_var("SELECT quotation_no FROM $quotation_table ORDER BY id DESC LIMIT 1");

$next_no = $last_no ? intval($last_no) + 1 : 370;

$customers = $wpdb->get_results(
    "SELECT id, customer_name FROM {$wpdb->prefix}cizic_customers ORDER BY customer_name ASC"
);
?>

<div class="wrap">

<h1>Add New Quotation</h1>

<form method="post" action="<?php echo admin_url('admin-post.php'); ?>">

<input type="hidden" name="action" value="cizic_save_quotation">

<tr>
    <th>Quotation No</th>
    <td>
        <input
            type="text"
            name="quotation_no"
            class="regular-text"
            value="<?php echo esc_attr($next_no); ?>"
            readonly>
    </td>
</tr>

<tr>
    <th>Quotation Type</th>
    <td>
        <select name="quotation_type" class="regular-text">

            <option value="General Quotation">General Quotation</option>

            <option value="AMC SALES QUOTATION">AMC SALES QUOTATION</option>

            <option value="NON AMC SALES QUOTATION">NON AMC SALES QUOTATION</option>

            <option value="INSTALLATIONS">INSTALLATIONS</option>

            <option value="REPAIRS">REPAIRS</option>

            <option value="MODERNIZATION">MODERNIZATION</option>

        </select>
    </td>
</tr>

<tr>
    <th>Customer</th>
    <td>

        <select name="customer_id" class="regular-text" required>

            <option value="">Select Customer</option>

            <?php foreach($customers as $customer): ?>

                <option value="<?php echo $customer->id; ?>">

                    <?php echo esc_html($customer->customer_name); ?>

                </option>

            <?php endforeach; ?>

        </select>

    </td>
</tr>

<tr>
    <th>Subject</th>
    <td>
        <input
            type="text"
            name="subject"
            class="regular-text">
    </td>
</tr>

<tr>
    <th>Building Name</th>
    <td>
        <input
            type="text"
            name="building_name"
            class="regular-text">
    </td>
</tr>

<tr>
    <th>Attention</th>
    <td>
        <input
            type="text"
            name="attention"
            class="regular-text">
    </td>
</tr>

<tr>
    <th>Payment Terms</th>
    <td>
        <textarea
            name="payment_terms"
            rows="4"
            cols="70"></textarea>
    </td>
</tr>

<tr>
    <th>Installation Terms</th>
    <td>
        <input
            type="text"
            name="installation_terms"
            class="regular-text">
    </td>
</tr>

<tr>
    <th>Warranty Period</th>
    <td>
        <select name="warranty_period">

            <option>6 Months</option>
            <option>1 Year</option>
            <option>2 Years</option>
            <option>3 Years</option>

        </select>
    </td>
</tr>

<tr>
    <th>Scope Of Work</th>
    <td>

        <textarea
            name="scope_of_work"
            rows="8"
            cols="80"></textarea>

    </td>
</tr>

<table class="form-table">

<h2>Quotation Items</h2>

<table class="widefat" id="items-table">

    <thead>
        <tr>
            <th width="5%">Sl</th>
            <th width="45%">Description</th>
            <th width="10%">Qty</th>
            <th width="10%">Unit</th>
            <th width="15%">Unit Price</th>
            <th width="15%">Total</th>
        </tr>
    </thead>

    <tbody>

        <tr>

            <td>1</td>

            <td>
                <input type="text" name="description[]" style="width:100%;">
            </td>

            <td>
                <input type="number" name="qty[]" value="1" min="1" style="width:70px;">
            </td>

            <td>

                <select name="unit[]">

                    <option>Nos</option>
                    <option>Set</option>
                    <option>Job</option>
                    <option>Lot</option>
                    <option>Meter</option>

                </select>

            </td>

            <td>
                <input type="number" name="unit_price[]" step="0.01" value="0.00">
            </td>

            <td>
                <input type="number" name="total_price[]" step="0.01" value="0.00" readonly>
            </td>

        </tr>

    </tbody>

</table>

<br>

<button type="button" class="button" id="add-row">
    + Add Row
</button>

<hr>

<h2>Quotation Summary</h2>

<table class="form-table">

<tr>

    <th>VAT</th>

    <td>

        <select id="vat_type" name="vat_type">

            <option value="without">Without VAT</option>

            <option value="5">VAT 5%</option>

        </select>

    </td>

</tr>

<tr>

    <th>Sub Total</th>

    <td>

        <input
            type="text"
            id="subtotal"
            name="subtotal"
            value="0.00"
            readonly>

    </td>

</tr>

<tr>

    <th>VAT Amount</th>

    <td>

        <input
            type="text"
            id="vat_amount"
            name="vat_amount"
            value="0.00"
            readonly>

    </td>

</tr>

<tr>

    <th>Grand Total</th>

    <td>

        <input
            type="text"
            id="grand_total"
            name="grand_total"
            value="0.00"
            readonly>

    </td>

</tr>

</table>

<p>

<input
    type="submit"
    class="button button-primary"
    value="Save Quotation">

</p>

<script>

function calculateTotal() {

    let subtotal = 0;

    document.querySelectorAll("#items-table tbody tr").forEach(function(row){

        let qty = parseFloat(row.querySelector('input[name="qty[]"]').value) || 0;
        let price = parseFloat(row.querySelector('input[name="unit_price[]"]').value) || 0;

        let total = qty * price;

        row.querySelector('input[name="total_price[]"]').value = total.toFixed(2);

        subtotal += total;

    });

    document.getElementById("subtotal").value = subtotal.toFixed(2);

    let vat = 0;

    if (document.getElementById("vat_type").value === "5") {
        vat = subtotal * 0.05;
    }

    document.getElementById("vat_amount").value = vat.toFixed(2);
    document.getElementById("grand_total").value = (subtotal + vat).toFixed(2);
}

document.getElementById("add-row").addEventListener("click", function () {

    let tbody = document.querySelector("#items-table tbody");
    let rowCount = tbody.rows.length + 1;

    let row = tbody.insertRow();

    row.innerHTML = `
        <td>${rowCount}</td>
        <td><input type="text" name="description[]" style="width:100%;"></td>
        <td><input type="number" name="qty[]" value="1" min="1" style="width:70px;"></td>
        <td>
            <select name="unit[]">
                <option>Nos</option>
                <option>Set</option>
                <option>Job</option>
                <option>Lot</option>
                <option>Meter</option>
            </select>
        </td>
        <td><input type="number" name="unit_price[]" step="0.01" value="0.00"></td>
        <td><input type="number" name="total_price[]" step="0.01" value="0.00" readonly></td>
    `;

    calculateTotal();
});

document.addEventListener("input", calculateTotal);
document.getElementById("vat_type").addEventListener("change", calculateTotal);

calculateTotal();

</script>

</form>

</div>