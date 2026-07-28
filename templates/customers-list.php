<?php
if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;

$table = $wpdb->prefix . 'cizic_customers';

$customers = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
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
                <th>Customer Code</th>
                <th>Customer Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Address</th>
                <th>City</th>
            </tr>
        </thead>

        <tbody>

        <?php if($customers){ ?>

            <?php foreach($customers as $customer){ ?>

            <tr>

                <td><?php echo esc_html($customer->customer_code); ?></td>

                <td><?php echo esc_html($customer->customer_name); ?></td>

                <td><?php echo esc_html($customer->phone); ?></td>

                <td><?php echo esc_html($customer->email); ?></td>

                <td><?php echo esc_html($customer->address); ?></td>

                <td><?php echo esc_html($customer->city); ?></td>

            </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="6">No customers found.</td>
            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>