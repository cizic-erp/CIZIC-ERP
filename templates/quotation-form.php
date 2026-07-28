<?php
if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;

$quotation_table = $wpdb->prefix . 'cizic_quotations';

$edit = false;
$quotation = null;

if (
    isset($_GET['action']) &&
    $_GET['action'] == 'edit' &&
    !empty($_GET['id'])
) {

    $edit = true;

    $quotation = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM $quotation_table WHERE id=%d",
            intval($_GET['id'])
        )
    );
}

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
<?php if($edit){ ?>
<input
    type="hidden"
    name="quotation_id"
    value="<?php echo $quotation->id; ?>">
<?php } ?>s

<tr>
    <th>Quotation No</th>
    <td>
        <input
            type="text"
            name="quotation_no"
            class="regular-text"
            value="<?php echo $edit ? esc_attr($quotation->quotation_no) : esc_attr($next_no); ?>"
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

                <option
value="<?php echo $customer->id; ?>"

<?php
if(
    $edit &&
    $quotation->customer_id == $customer->id
){
    echo 'selected';
}
?>>

<?php echo esc_html($customer->customer_name); ?>

</option>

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
class="regular-text"
value="<?php echo $edit ? esc_attr($quotation->subject) : ''; ?>"
    </td>
</tr>

<tr>
    <th>Building Name</th>
    <td>
        <input
    type="text"
    name="building_name"
    class="regular-text"
    value="<?php echo $edit ? esc_attr($quotation->building_name) : ''; ?>">
    </td>
</tr>

<tr>
    <th>Attention</th>
    <td>
        <input
            type="text"
            name="attention"
            class="regular-text"
            value="<?php echo $edit ? esc_attr($quotation->attention) : ''; ?>">
    </td>
</tr>

<tr>
    <th>Payment Terms</th>
    <td>
        <textarea
            name="payment_terms"
            rows="4"
            cols="70"><?php echo $edit ? esc_textarea($quotation->payment_terms) : ''; ?></textarea>
    </td>
</tr>

<tr>
    <th>Installation Terms</th>
    <td>
        <textarea
            name="installation_terms"
            rows="4"
            cols="70"><?php echo $edit ? esc_textarea($quotation->installation_terms) : ''; ?></textarea>
    </td>
</tr>

<tr>
    <th>Delivery Terms</th>
    <td>
        <textarea
            name="delivery_terms"
            rows="4"
            cols="70"><?php echo $edit ? esc_textarea($quotation->delivery_terms) : ''; ?></textarea>
    </td>
</tr>

<tr>
    <th>Warranty Period</th>
    <td>
        <select name="warranty_period">

            <option value="6 Months" <?php selected($edit ? $quotation->warranty_period : '', '6 Months'); ?>>6 Months</option>

            <option value="1 Year" <?php selected($edit ? $quotation->warranty_period : '', '1 Year'); ?>>1 Year</option>

            <option value="2 Years" <?php selected($edit ? $quotation->warranty_period : '', '2 Years'); ?>>2 Years</option>

            <option value="3 Years" <?php selected($edit ? $quotation->warranty_period : '', '3 Years'); ?>>3 Years</option>

        </select>
    </td>
</tr>

<tr>
    <th>Scope Of Work</th>
    <td>

        <textarea
    name="scope_of_work"
    rows="8"
    cols="80"><?php echo $edit ? esc_textarea($quotation->scope_of_work) : ''; ?></textarea>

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
            <th width="5%">Action</th>
        </tr>
    </thead>

  <tbody>

<?php

$item_table = $wpdb->prefix . 'cizic_quotation_items';

if ($edit) {

    $items = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $item_table WHERE quotation_id=%d ORDER BY id ASC",
            $quotation->id
        )
    );

    if ($items) {

        foreach ($items as $index => $item) {

?>

<tr>

    <td><?php echo $index + 1; ?></td>

    <td>
        <input
            type="text"
            name="description[]"
            value="<?php echo esc_attr($item->description); ?>"
            style="width:100%;">
    </td>

    <td>
        <input
            type="number"
            name="qty[]"
            value="<?php echo esc_attr($item->qty); ?>"
            min="1"
            style="width:70px;">
    </td>

    <td>

        <select name="unit[]">

            <option value="Nos" <?php selected($item->unit,'Nos'); ?>>Nos</option>
            <option value="Set" <?php selected($item->unit,'Set'); ?>>Set</option>
            <option value="Job" <?php selected($item->unit,'Job'); ?>>Job</option>
            <option value="Lot" <?php selected($item->unit,'Lot'); ?>>Lot</option>
            <option value="Meter" <?php selected($item->unit,'Meter'); ?>>Meter</option>

        </select>

    </td>

    <td>
        <input
            type="number"
            name="unit_price[]"
            step="0.01"
            value="<?php echo esc_attr($item->unit_price); ?>">
    </td>

    <td>
        <input
            type="number"
            name="total_price[]"
            step="0.01"
            value="<?php echo esc_attr($item->total_price); ?>"
            readonly>
    </td>

    <td>
        <button type="button" class="button remove-row">Remove</button>
    </td>

</tr>

<?php

        }

    }

} else {

?>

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

    <td>
        <button type="button" class="button remove-row">Remove</button>
    </td>

</tr>

<?php } ?>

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

    <option
        value="without"
        <?php selected($edit ? $quotation->vat_type : '', 'without'); ?>>
        Without VAT
    </option>

    <option
        value="5"
        <?php selected($edit ? $quotation->vat_type : '', '5'); ?>>
        VAT 5%
    </option>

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
            value="<?php echo $edit ? esc_attr($quotation->subtotal) : '0.00'; ?>"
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
            value="<?php echo $edit ? esc_attr($quotation->vat_amount) : '0.00'; ?>"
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
            value="<?php echo $edit ? esc_attr($quotation->grand_total) : '0.00'; ?>"
            readonly>
    </td>
</tr>

</table>

<hr>

<p>
    <label>
        <input
type="checkbox"
id="show_offer"
<?php if($edit && !empty($quotation->offer)) echo 'checked'; ?>>
        <strong>Offer</strong>
    </label>
</p>

<div id="offer_box" style="display:none; margin-bottom:15px;">
    <textarea name="offer" rows="4" style="width:100%;"><?php echo $edit ? esc_textarea($quotation->offer) : ''; ?></textarea>
</div>

<p>
    <label>
    <input
type="checkbox"
id="show_note"
<?php if($edit && !empty($quotation->note)) echo 'checked'; ?>>
        <strong>Note</strong>
    </label>
</p>

<div id="note_box" style="display:none; margin-bottom:15px;">
    <textarea name="note" rows="4" style="width:100%;"><?php echo $edit ? esc_textarea($quotation->note) : ''; ?></textarea>
</div>

<p>
    <label>
      <input
type="checkbox"
id="show_customer_scope"
<?php if($edit && !empty($quotation->customer_scope)) echo 'checked'; ?>>
        <strong>Customer Scope</strong>
    </label>
</p>

<div id="customer_scope_box" style="display:none; margin-bottom:15px;">
    <textarea name="customer_scope" rows="4" style="width:100%;"><?php echo $edit ? esc_textarea($quotation->customer_scope) : ''; ?></textarea>
</div>

<p>
    <label>
       <input
type="checkbox"
id="show_warranty"
<?php if($edit && !empty($quotation->warranty)) echo 'checked'; ?>>
        <strong>Warranty</strong>
    </label>
</p>

<div id="warranty_box" style="display:none; margin-bottom:15px;">
<textarea name="warranty" rows="4" style="width:100%;"><?php echo $edit ? esc_textarea($quotation->warranty) : ''; ?></textarea>
</div>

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
    <td><button type="button" class="button remove-row">Remove</button></td>
`;

    calculateTotal();
});

document.addEventListener("input", calculateTotal);
document.getElementById("vat_type").addEventListener("change", calculateTotal);

calculateTotal();

document.addEventListener("click", function(e){

    if(e.target.classList.contains("remove-row")){

        if(document.querySelectorAll("#items-table tbody tr").length == 1){
            alert("At least one item is required.");
            return;
        }

        e.target.closest("tr").remove();

        calculateTotal();

        document.querySelectorAll("#items-table tbody tr").forEach(function(row,index){
            row.cells[0].innerHTML = index + 1;
        });

    }

});

window.onload = function () {

    if (document.getElementById('show_offer').checked) {
        document.getElementById('offer_box').style.display = 'block';
    }

    if (document.getElementById('show_note').checked) {
        document.getElementById('note_box').style.display = 'block';
    }

    if (document.getElementById('show_customer_scope').checked) {
        document.getElementById('customer_scope_box').style.display = 'block';
    }

    if (document.getElementById('show_warranty').checked) {
        document.getElementById('warranty_box').style.display = 'block';
    }

};
document.getElementById('show_offer').onchange = function () {
    document.getElementById('offer_box').style.display =
        this.checked ? 'block' : 'none';
};

document.getElementById('show_note').onchange = function () {
    document.getElementById('note_box').style.display =
        this.checked ? 'block' : 'none';
};

document.getElementById('show_customer_scope').onchange = function () {
    document.getElementById('customer_scope_box').style.display =
        this.checked ? 'block' : 'none';
};

document.getElementById('show_warranty').onchange = function () {
    document.getElementById('warranty_box').style.display =
        this.checked ? 'block' : 'none';
};

</script>

</form>

</div>