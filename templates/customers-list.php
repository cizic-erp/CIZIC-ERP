<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">

    <h1 class="wp-heading-inline">Customers</h1>

    <a href="<?php echo admin_url('admin.php?page=cizic-add-customer'); ?>" class="page-title-action">
    Add New Customer
</a>

    <hr class="wp-header-end">

    <table class="widefat striped">
        <thead>
            <tr>
                <th width="120">Customer Code</th>
                <th>Customer Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>City</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>CUS001</td>
                <td>Demo Customer</td>
                <td>9876543210</td>
                <td>demo@gmail.com</td>
                <td>Trivandrum</td>
            </tr>

        </tbody>

    </table>

</div>

<div class="wrap">

    <h1 class="wp-heading-inline">Quotations</h1>

    <a href="<?php echo admin_url('admin.php?page=cizic-add-quotation'); ?>"
       class="page-title-action">
       Add New Quotation
    </a>

    <hr class="wp-header-end">

    <table class="widefat striped">
        <thead>
            <tr>
                <th>Quotation No</th>
                <th>Type</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td colspan="5">No quotations found.</td>
            </tr>

        </tbody>

    </table>

</div>