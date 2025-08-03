<?php
/**
 * HTML2PDF Librairy - example
 *
 * HTML => PDF convertor
 * distributed under the LGPL License
 *
 * @author      Laurent MINGUET <webmaster@html2pdf.fr>
 *
 * isset($_GET['vuehtml']) is not mandatory
 * it allow to display the result in the HTML format
 */

    // get the HTML
    set_time_limit(0);  
    ob_start();
    include('http://localhost/syslegal/jclientes.php?v_codcli=1');
    //require_once('http://localhost/syslegal/buscadorlp_ficha.php?v_tipcli=PN&v_idepro=1');
    //include($_SERVER['DOCUMENT_ROOT']."/syslegal/buscadorlp_ficha.php?v_tipcli=PN&v_idepro=1");
    $content = ob_get_clean();

    // convert in PDF
    require_once(dirname(__FILE__).'/html2pdf.class.php');
    try
    {
        $html2pdf = new HTML2PDF('P', 'A4', 'fr');
//      $html2pdf->setModeDebug();
        $html2pdf->setDefaultFont('Arial');
        $html2pdf->writeHTML($content, isset($_GET['vuehtml']));
        $html2pdf->Output('exemple00.pdf');
    }
    catch(HTML2PDF_exception $e) {
        echo $e;
        exit;
    }
