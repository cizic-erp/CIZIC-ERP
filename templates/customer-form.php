<?php

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">

    <h1>Add New Customer</h1>

    <form method="post">

    <?php wp_nonce_field('cizic_save_customer'); ?>

    <table class="form-table">

            <tr>
                <th>Customer Name</th>
                <td>
                    <input type="text" name="customer_name" class="regular-text" required>
                </td>
            </tr>

            <tr>
                <th>Company Name</th>
                <td>
                    <input type="text" name="company_name" class="regular-text">
                </td>
            </tr>

            <tr>
                <th>Phone</th>
                <td>
                    <input type="text" name="phone" class="regular-text">
                </td>
            </tr>

            <tr>
                <th>Email</th>
                <td>
                    <input type="email" name="email" class="regular-text">
                </td>
            </tr>

        </table>

        <p>
            <input
                type="submit"
                name="save_customer"
                value="Save Customer"
                class="button button-primary">

            <a href="<?php echo admin_url('admin.php?page=cizic-customers'); ?>" class="button">
                Cancel
            </a>
        </p>

    </form>

</div>