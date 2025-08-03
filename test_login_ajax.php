<!DOCTYPE html>
<html>
<head>
    <title>Prueba de Login AJAX - SysLegal</title>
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
        button:disabled { background: #ccc; cursor: not-allowed; }
        .result { 
            margin-top: 20px; 
            padding: 15px; 
            border-radius: 4px; 
            border-left: 4px solid #007cba; 
            background: #f8f9fa; 
            white-space: pre-wrap;
            font-family: monospace;
        }
        .success { border-left-color: #28a745; background: #d4edda; }
        .error { border-left-color: #dc3545; background: #f8d7da; }
        .loading { border-left-color: #ffc107; background: #fff3cd; }
    </style>
</head>
<body>
    <h1>Prueba de Login AJAX - SysLegal</h1>
    
    <form id="loginForm">
        <div class="form-group">
            <label for="v_ususys">Usuario:</label>
            <input type="text" id="v_ususys" name="v_ususys" value="admin" required>
        </div>
        
        <div class="form-group">
            <label for="v_clasys">Contraseña:</label>
            <input type="password" id="v_clasys" name="v_clasys" value="monte350pr" required>
        </div>
        
        <button type="submit" id="submitBtn">Probar Login</button>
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
        <li>El resultado aparecerá en la misma página</li>
        <li>Si el login es exitoso, verás "success" como respuesta</li>
    </ol>
    
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const resultDiv = document.getElementById('result');
            
            // Deshabilitar botón y mostrar carga
            submitBtn.disabled = true;
            submitBtn.textContent = 'Procesando...';
            resultDiv.innerHTML = 'Enviando petición de login...';
            resultDiv.style.display = 'block';
            resultDiv.className = 'result loading';
            
            // Obtener datos del formulario
            const formData = new FormData();
            formData.append('v_ususys', document.getElementById('v_ususys').value);
            formData.append('v_clasys', document.getElementById('v_clasys').value);
            
            // Enviar petición AJAX
            fetch('login_sql.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Mostrar resultado
                resultDiv.innerHTML = 'Respuesta del servidor:\n\n' + data;
                
                if (data.includes('success')) {
                    resultDiv.className = 'result success';
                } else if (data.includes('incorrecta') || data.includes('no existe')) {
                    resultDiv.className = 'result error';
                } else {
                    resultDiv.className = 'result';
                }
            })
            .catch(error => {
                resultDiv.innerHTML = 'Error en la petición:\n\n' + error.message;
                resultDiv.className = 'result error';
            })
            .finally(() => {
                // Rehabilitar botón
                submitBtn.disabled = false;
                submitBtn.textContent = 'Probar Login';
            });
        });
    </script>
</body>
</html> 