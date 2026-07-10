php
<?php

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">

    <h1>Add New Customer</h1>

    <table class="form-table">

        <tr>
            <th>Customer Name</th>
            <td>
                <input type="text" class="regular-text">
            </td>
        </tr>

        <tr>
            <th>Company Name</th>
            <td>
                <input type="text" class="regular-text">
            </td>
        </tr>

        <tr>
            <th>Phone</th>
            <td>
                <input type="text" class="regular-text">
            </td>
        </tr>

        <tr>
            <th>Email</th>
            <td>
                <input type="email" class="regular-text">
            </td>
        </tr>

    </table>

    <p>
        <button class="button button-primary">
            Save Customer
        </button>

        <a href="#" class="button">
            Cancel
        </a>
    </p>

</div>