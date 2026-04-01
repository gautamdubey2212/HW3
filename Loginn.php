<?php
include "Db.php";

    if($_SERVER["REQUEST_METHOD"]==="POST"){
    $Username =$_POST["username"];
    $Password =$_POST["password"];

    $sql=$conn->prepare("select password from proj where username=?");
    $sql->bind_param('s',$Username);
    $sql->execute();
    $sql->store_result();
    $sql->bind_result($pv);
    if($sql->fetch()&&password_verify($Password,$pv)){
        $_SESSION["name"]=$Username;
        header("Location:Dashboard.php");
    };
};

?>

<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <form method="POST">
                <div
                    class="container mt-5 col-5 rounded shadow border p-5"
                >


                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="username"
                            id="username"
                            placeholder=""
                        />
                        <label for="username">Username</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="password"
                            id="password"
                            placeholder=""
                        />
                        <label for="password">Password</label>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                    
                </div>
                
            </form>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
