<!DOCTYPE html>
<html lang="pt-br">

<head>
    <base href="/virtus/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="views/assets/css/style.css">
    <link rel="stylesheet" href="views/assets/css/login.css">
    <title>Login</title>
</head>

<body class="bg-success">
    <div class="container vh-100 d-flex justify-content-center align-items-center ">
        <div class="menu show position-static shadow-xl" style="--bs-menu-min-width: 300px;">
            <div id="advise" class="d-none alert theme-danger" role="alert">
                <p></p>
            </div>
            <div id="virtus" class="container self-center text-center">
                <img width="150" height="150" class="img-fluid" src="views/assets/imgs/logo2.svg" alt="VIRTUS">
            </div>
            <h1 class="d-flex justify-content-center">Login</h1>
            <form id="formLogin" class="d-flex flex-column gap-3 p-3">
                <div>
                    <label for="exampleMenuFormEmail1" class="form-label">Email address</label>
                    <input name="email" type="email" class="form-control" id="exampleMenuFormEmail1"
                        placeholder="email@example.com">
                </div>
                <div>
                    <label for="exampleMenuFormPassword1" class="form-label">Password</label>
                    <input id="inputPassword" name="password" type="password" class="form-control"
                        placeholder="Password">
                </div>
                <div class="form-field">
                    <input id="showPassword" type="checkbox" class="check" />
                    <label for="showPassword">Mostrar senha</label>
                </div>
                <div class="vstack gap-2">
                    <button type="submit" class="btn btn-solid bg-success">Sign in</button>
                    <a class="theme-secondary p-2" href="./login">Forgot password?</a>
                </div>
            </form>
        </div>
    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="/virtus/views/assets/js/login.js" defer></script>

</html>