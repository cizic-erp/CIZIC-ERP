<?php

if (!defined('ABSPATH')) {
    exit;
}

?>

<style>

@media print{

    .pdf-toolbar{
        display:none !important;
    }

}

</style>

<div class="wrap pdf-toolbar">

    <p style="margin-bottom:15px;">

        <button onclick="window.print();" class="button button-primary">
            🖨 Print
        </button>

        <button onclick="downloadPDF();" class="button button-primary">
            📄 Download PDF
        </button>

        <a href="javascript:history.back();" class="button">
            ← Back
        </a>

    </p>

</div>

<div id="quotation-area">

<?php
require_once CIZIC_PLUGIN_PATH . 'templates/quotation-view.php';
?>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>

function downloadPDF(){

    document.querySelector('.pdf-toolbar').style.display='none';

    var element=document.getElementById('quotation-area');

    html2pdf().set({

        margin:5,

        filename:'Quotation-<?php echo $id ?? "Quotation"; ?>.pdf',

        image:{type:'jpeg',quality:1},

        html2canvas:{
            scale:3,
            useCORS:true
        },

        jsPDF:{
            unit:'mm',
            format:'a4',
            orientation:'portrait'
        }

    }).from(element).save().then(function(){

        document.querySelector('.pdf-toolbar').style.display='block';

    });

}

</script>