<!DOCTYPE html>
<html>
<head>
    <title>Prueba de Login - SysLegal</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="password"] { 
            width: 300px; 
            padding: 8px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }
        button { 
            background: #007cba; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        button:hover { background: #005a87; }
        .result { 
            margin-top: 20px; 
            padding: 15px; 
            border-radius: 4px; 
            border-left: 4px solid #007cba; 
            background: #f8f9fa; 
        }
        .success { border-left-color: #28a745; background: #d4edda; }
        .error { border-left-color: #dc3545; background: #f8d7da; }
    </style>
</head>
<body>
    <h1>Prueba de Login - SysLegal</h1>
    
    <form id="loginForm" method="POST" action="login_simple.php">
        <div class="form-group">
            <label for="v_ususys">Usuario:</label>
            <input type="text" id="v_ususys" name="v_ususys" value="admin" required>
        </div>
        
        <div class="form-group">
            <label for="v_clasys">Contraseña:</label>
            <input type="password" id="v_clasys" name="v_clasys" value="monte350pr" required>
        </div>
        
        <button type="submit">Probar Login</button>
    </form>
    
    <div id="result" class="result" style="display: none;"></div>
    
    <h2>Credenciales de Prueba:</h2>
    <ul>
        <li><strong>admin</strong> / <strong>monte350pr</strong></li>
        <li><strong>practicante</strong> / <strong>123456</strong></li>
        <li><strong>asistente</strong> / <strong>123456</strong></li>
        <li><strong>vittorio</strong> / <strong>25504324</strong></li>
        <li><strong>secretaria</strong> / <strong>peru2021</strong></li>
    </ul>
    
    <h2>Instrucciones:</h2>
    <ol>
        <li>Cambia las credenciales en el formulario si quieres probar otros usuarios</li>
        <li>Haz clic en "Probar Login"</li>
        <li>Revisa el resultado en la página que se abre</li>
        <li>Si el login es exitoso, verás "✅ Contraseña correcta"</li>
    </ol>
    
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            // Mostrar mensaje de carga
            document.getElementById('result').innerHTML = 'Procesando login...';
            document.getElementById('result').style.display = 'block';
            document.getElementById('result').className = 'result';
        });
    </script>
</body>
</html> 