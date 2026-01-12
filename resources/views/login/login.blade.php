<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form Login</title>
    <link rel="stylesheet" href="css/styleLogin.css">
</head>
<body>
    <section>
        <div class="container">
            <div class="head">
                <label>Login</label>
            </div>
            <div class="form">
                <form action="/login" method="post">
                    @csrf
                    <div class="email">
                        <label for="email">Email</label>
                    </div>
                    <div class="email-type">
                        <input type="email" name="email" id="email" placeholder="Email">
                    </div>
                    <div class="password">
                        <label for="password">Password</label>
                    </div>
                    <div class="password-type">
                        <input type="password" name="password" id="password" placeholder="Password">
                    </div>
                    <div class="button">
                        <button type="submit">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</body>
</html>