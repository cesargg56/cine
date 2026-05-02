<!-- view/auth/login.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Cinema</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#0f172a;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-container{
            background:white;
            width:400px;
            padding:40px;
            border-radius:15px;
            box-shadow:0 0 20px rgba(0,0,0,.3);
        }

        h1{
            text-align:center;
            margin-bottom:10px;
            color:#111827;
        }

        p{
            text-align:center;
            margin-bottom:25px;
            color:#6b7280;
        }

        .form-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            outline:none;
        }

        input:focus{
            border-color:#2563eb;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            background:#2563eb;
            color:white;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#1d4ed8;
        }

        .error{
            background:#fee2e2;
            color:#dc2626;
            padding:10px;
            margin-bottom:15px;
            border-radius:8px;
            text-align:center;
        }

    </style>

</head>
<body>

    <div class="login-container">

        <h1>CINEMA</h1>

        <p>Iniciar Sesión</p>

        <?php if(isset($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

       <form action="index.php?action=auth_login" method="POST">

    <div class="form-group">

        <label>Usuario</label>

        <input
            type="text"
            name="usuario"
            required
            autocomplete="off"
        >

    </div>

    <div class="form-group">

        <label>Contraseña</label>

        <input
            type="password"
            name="password"
            required
            autocomplete="off"
        >

    </div>

    <button type="submit">
        Ingresar
    </button>

</form>
    </div>

</body>
</html>