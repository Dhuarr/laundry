<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="grid place-items-center bg-gray-200 text-black "> 
    <main class="max-w-[50rem] ">
        <form  action="proses_login_dekripsi.php" method="POST" class="flex flex-col gap-[.5rem] bg-white px-7 py-5 rounded-md mt-1 shadow-xl ">
            <h1 class="text-black text-4xl w-100 text-center">LOGIN</h1>
            
            <div class="form-group w-100 flex flex-col gap-[.5rem]">
                <label class="block font-bold text-black" for="i-username">Username</label>           
                <input class="w-100 px-4 py-1 border-2 border-black rounded bg-gray-400 " id="i-username" type="text" name="username">
            </div>
            <div class="form-group w-100 flex flex-col gap-[.5rem]">
                <label class="block font-bold text-black" for="i-password">Password</label> 
                <input class="w-100 px-4 py-1 border-2 border-black rounded bg-gray-400" id="i-password" type="password" name="password">
            </div>
            
            <input type="submit" value="Login" class="cursor-pointer mx-auto mt-2 font-bold text-black hover:bg-gray-400 border-2 border-black w-[min-content] px-2 rounded py-1 active:">
        </form>
    </main>
</body>
</html>