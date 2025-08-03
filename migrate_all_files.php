<?php
$dir = __DIR__;
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        $content = file_get_contents($file);

        // Reemplazar mysql_query
        $content = preg_replace(
            '/mysql_query\s*\(([^;]+)\);/',
            'executeQuery($pdo, $1);',
            $content
        );

        // Reemplazar mysql_fetch_array
        $content = preg_replace(
            '/mysql_fetch_array\s*\(([^;]+)\);/',
            'getRow($pdo, $1);',
            $content
        );

        // Reemplazar mysql_num_rows
        $content = preg_replace(
            '/mysql_num_rows\s*\(([^;]+)\);/',
            'count(getRows($pdo, $1));',
            $content
        );

        // Reemplazar mysql_connect y mysql_select_db
        $content = preg_replace(
            '/mysql_connect\s*\(([^;]+)\);/',
            '// Conexión PDO ya configurada en config.php',
            $content
        );
        $content = preg_replace(
            '/mysql_select_db\s*\(([^;]+)\);/',
            '// Base de datos seleccionada por PDO',
            $content
        );

        file_put_contents($file, $content);
    }
}
echo "Migración automática completada.";
?>