<?php
if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    wp_die('Quotation not found.');
}

$id = intval($_GET['id']);

$quotation = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}cizic_quotations WHERE id=%d",
        $id
    )
);
$customer_table = $wpdb->prefix . 'cizic_customers';

$customer = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM $customer_table WHERE id=%d",
        $quotation->customer_id
    )
);
if (!$quotation) {
    wp_die('Quotation not found.');
}

$customer = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}cizic_customers WHERE id=%d",
        $quotation->customer_id
    )
);

$items = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}cizic_quotation_items
        WHERE quotation_id=%d
        ORDER BY sl_no ASC",
        $id
    )
);
?>

<style>

@page{
    size:A4;
    margin:10mm;
}

html,body{
    margin:0;
    padding:0;
}

body{
    background:#f3f3f3;
    font-family:Arial, Helvetica, sans-serif;
}

.cizic-page{
    width:190mm;
    min-height:267mm;
    display:flex;
    flex-direction:column;
    margin:0 auto;
    background:#fff;
    padding:10mm 12mm 10mm 12mm;
    box-sizing:border-box;
    color:#222;
}

.top-line{
    width:calc(100% + 24mm);
    height:5mm;
    background:#727682;
    margin:-7mm -12mm 12mm -12mm;
}

.logo{
    position:absolute;
    top:10mm;
    right:12mm;
}

.logo img{
    width:170px;
    height:auto;
    display:block;
}

.quote-box{
    width:370px;
    border-collapse:collapse;
    margin-bottom:20px;
    margin-top:10px;
}

.quote-box td{
    border:1px solid #666;
    padding:4px 8px;
    height:20px;
    font-size:13px;
}

.clear{
    clear:both;
}

.info-table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    margin-bottom:15px;
}

.info-table td{
    border:1px solid #666;
    padding:4px 8px;
    font-size:14px;
    vertical-align:middle;
}

.section-title{
    font-size:14px;
    font-weight:bold;
    margin:15px 0 5px;
}

.footer-area{
    margin-top:auto;
    page-break-inside:avoid;
}

.pdf-buttons{
    text-align:center;
    margin-top:20px;
}

table{
    page-break-inside:auto;
}

tr{
    page-break-inside:avoid;
    page-break-after:auto;
}


</style>

<div class="cizic-page">

<div class="top-line"></div>

<div class="logo">

<?php

$logo = CIZIC_PLUGIN_PATH . 'assets/logo.png';

$logoData = '';

if (file_exists($logo)) {

    $type = pathinfo($logo, PATHINFO_EXTENSION);

    $data = file_get_contents($logo);

    $logoData = 'data:image/' . $type . ';base64,' . base64_encode($data);

}

?>

<img src="<?php echo $logoData; ?>"
style="width:170px;height:auto;display:block;">

</div>
<table class="quote-box" style="width:300px; float:left;">

<tr>
    <td style="width:110px;"><strong>Date</strong></td>
    <td> <?php echo date('d-m-Y'); ?> </td>
</tr>

<tr>
    <td style="width:110px;"><strong>Quote Reference</strong></td>
    <td><?php echo esc_html($quotation->quotation_no); ?></td>
</tr>

</table>

<div class="clear"></div>

<table class="info-table">

<tr>
    <td width="18%"><strong>Client Details</strong></td>

    <td width="34%">
        <div style="font-weight:bold; margin-bottom:4px;">
            <?php echo esc_html($customer->customer_name); ?>
        </div>

        <div>
            <?php echo nl2br(esc_html($customer->address)); ?>
        </div>
    </td>

    <td width="18%"><strong>Building Name</strong></td>

    <td width="30%">
        <?php echo esc_html($quotation->building_name); ?>
    </td>
</tr>

<tr>
    <td><strong>Attention</strong></td>
    <td>
        <?php echo esc_html($quotation->attention); ?>
    </td>

    <td><strong>Installation</strong></td>
    <td>
        <?php echo nl2br(esc_html($quotation->installation_terms)); ?>
    </td>

</tr>

<tr>
    <td><strong>Subject</strong></td>
    <td>
        <?php echo esc_html($quotation->subject); ?>
    </td>

    <td><strong>Delivery</strong></td>
    <td>
        <?php echo nl2br(esc_html($quotation->delivery_terms)); ?>
    </td>
</tr>

<tr>
    <td><strong>Warranty Period</strong></td>
    <td>
        <?php echo esc_html($quotation->warranty_period); ?>
    </td>

    <td><strong>Payment Terms</strong></td>
    <td>
        <?php echo nl2br(esc_html($quotation->payment_terms)); ?>
    </td>
</tr>

</table>

<h3 class="section-title">Scope of Work</h3>

<div style="border:1px solid #999;padding:8px;margin-bottom:15px;">
    <?php echo nl2br(esc_html($quotation->scope_of_work)); ?>
</div>


<?php

$item_table = $wpdb->prefix . 'cizic_quotation_items';

$items = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $item_table WHERE quotation_id = %d ORDER BY sl_no ASC",
        $quotation->id
    )
);

?>

<h3 class="section-title">Quotation Items</h3>

<table style="width:100%;border-collapse:collapse;border:1px solid #999;">

<thead>
<tr style="background:#e9e9e9;height:24px;">

<th style="width:6%;border:1px solid #999;padding:4px;">Sl</th>
<th style="width:52%;border:1px solid #999;padding:4px;">Description</th>
<th style="width:8%;border:1px solid #999;padding:4px;">Qty</th>
<th style="width:10%;border:1px solid #999;padding:4px;">Unit</th>
<th style="width:12%;border:1px solid #999;padding:4px;">Unit Price</th>
<th style="width:12%;border:1px solid #999;padding:4px;">Total</th>

</tr>
</thead>

<tbody>

<?php foreach($items as $item){ ?>

<tr style="height:22px;">

<td style="border-left:1px solid #999;border-right:1px solid #999;padding:4px;text-align:center;">
<?php echo $item->sl_no; ?>
</td>

<td style="border-right:1px solid #999;padding:4px;">
<?php echo esc_html($item->description); ?>
</td>

<td style="border-right:1px solid #999;padding:4px;text-align:center;">
<?php echo $item->qty; ?>
</td>

<td style="border-right:1px solid #999;padding:4px;text-align:center;">
<?php echo esc_html($item->unit); ?>
</td>

<td style="border-right:1px solid #999;padding:4px;text-align:right;">
<?php echo number_format($item->unit_price,2); ?>
</td>

<td style="border-right:1px solid #999;padding:4px;text-align:right;">
<?php echo number_format($item->total_price,2); ?>
</td>

</tr>

<?php } ?>

<?php

$row_count = count($items);

$minimum_rows = 7;

if($row_count < $minimum_rows){

    for($i=$row_count;$i<$minimum_rows;$i++){

?>

<tr style="height:22px;">

<td style="border-left:1px solid #999;border-right:1px solid #999;">&nbsp;</td>
<td style="border-right:1px solid #999;">&nbsp;</td>
<td style="border-right:1px solid #999;">&nbsp;</td>
<td style="border-right:1px solid #999;">&nbsp;</td>
<td style="border-right:1px solid #999;">&nbsp;</td>
<td style="border-right:1px solid #999;">&nbsp;</td>

</tr>

<?php

    }

}

?>

</tbody>

</table>

<!-- Total Box -->
<table style="width:100%; border-collapse:collapse; table-layout:fixed;">

<tr style="height:20px;">
    <td style="width:80%;border:1px solid #999;padding:4px 6px;text-align:right;">
        Final Price
    </td>

    <td style="width:20%;border:1px solid #999;padding:4px 6px;">

        <table style="width:100%;border-collapse:collapse;">
            <tr>
                <td style="width:35%;">AED</td>
                <td style="width:65%;text-align:right;">
                    <strong><?php echo number_format($quotation->subtotal,2); ?></strong>
                </td>
            </tr>
        </table>

    </td>
</tr>

<tr style="height:20px;">
    <td style="border:1px solid #999;padding:4px 6px;text-align:right;">
        VAT 5%
    </td>

    <td style="border:1px solid #999;padding:4px 6px;">

        <table style="width:100%;border-collapse:collapse;">
            <tr>
                <td style="width:35%;">AED</td>
                <td style="width:65%;text-align:right;">
                    <?php echo number_format($quotation->vat_amount,2); ?>
                </td>
            </tr>
        </table>

    </td>
</tr>

<tr style="height:20px;">
    <td style="border:1px solid #999;padding:4px 6px;text-align:right;font-weight:bold;">
        TOTAL PRICE INCLUDING VAT
    </td>

    <td style="border:1px solid #999;padding:4px 6px;">

        <table style="width:100%;border-collapse:collapse;">
            <tr>
                <td style="width:35%;font-weight:bold;">AED</td>
                <td style="width:65%;text-align:right;font-weight:bold;">
                    <?php echo number_format($quotation->grand_total,2); ?>
                </td>
            </tr>
        </table>

    </td>
</tr>

<tr>
    <td colspan="2" style="border:1px solid #999;padding:8px;">
        Total price including VAT (in words): AED _________________________________ Only
    </td>
</tr>

</table>

<?php if (!empty($quotation->offer)) : ?>
<h3 class="section-title">Offer</h3>
<div style="margin-bottom:15px;">
<?php echo nl2br(esc_html($quotation->offer)); ?>
</div>
<?php endif; ?>

<?php if (!empty($quotation->note)) : ?>
<h3 class="section-title">Note</h3>
<div style="margin-bottom:15px;">
<?php echo nl2br(esc_html($quotation->note)); ?>
</div>
<?php endif; ?>

<?php if (!empty($quotation->customer_scope)) : ?>
<h3 class="section-title">Customer Scope</h3>
<div style="margin-bottom:15px;">
<?php echo nl2br(esc_html($quotation->customer_scope)); ?>
</div>
<?php endif; ?>

<?php if (!empty($quotation->warranty)) : ?>
<h3 class="section-title">Warranty</h3>
<div style="margin-bottom:20px;">
    <?php echo nl2br(esc_html($quotation->warranty)); ?>
</div>
<?php endif; ?>

<!-- Footer -->
<div style="margin-top:30px;"></div>

<div class="footer-area">

<table style="width:100%;border-collapse:collapse;">

<tr>

<td width="50%" style="vertical-align:top;">

<strong>Thanks & Regards</strong><br><br>

Operation Manager

</td>

<td width="50%" style="text-align:right;vertical-align:top;">

<strong>Customer Signature</strong><br><br><br>

Date: __________________

</td>

</tr>

</table>

<div style="border-top:2px solid #727682;margin-top:12px;padding-top:6px;">

<table style="width:100%;border-collapse:collapse;table-layout:fixed;font-size:11px;">

<tr>

<td style="width:25%;text-align:left;white-space:nowrap;">

<img src="<?php echo $phoneIcon; ?>" width="10" style="vertical-align:middle;">
&nbsp;0506201637

</td>

<td style="width:35%;text-align:center;white-space:nowrap;">

<img src="<?php echo $mailIcon; ?>" width="10" style="vertical-align:middle;">
&nbsp;info@cizicelevator.com

</td>

<td style="width:40%;text-align:right;line-height:1.2;">

<img src="<?php echo $locationIcon; ?>" width="10" style="vertical-align:top;">
&nbsp;Al Goze First, Office No.82<br>
Adel Mohamed Ali Rash Almarzouqi, Dubai, UAE

</td>

</tr>

</table>

</div>

</div>

<?php if (!defined('DOMPDF_RUNNING')) { ?>

<div class="pdf-buttons">

<a href="javascript:window.print()" class="button button-primary">
Print
</a>

<a href="<?php echo admin_url('admin.php?page=cizic-pdf&id=' . $quotation->id); ?>" class="button">
Download PDF
</a>

<a href="<?php echo admin_url('admin.php?page=cizic-quotations'); ?>" class="button">
Back
</a>

</div>

<?php } ?>

</div>
</div>