<?php

require_once __DIR__ .'/../config.php';

$error = [];
$name = '';
$email = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? '');
    $email = strtolower(trim($_POST["email"] ?? ''));
    $password = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm-password"] ?? '';

    if($name === ''){
         $error[] = "Name is required!";   
    } else if (!preg_match("/^[\p{L}][\p{L}\s'.-]{0,254}$/u", $name)) {
        $error[] = "Name can only contain letters, spaces, apostrophes, periods, and one number";
    }   

    if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
        $error[] = "Enter a valid email.";
    }

    $password_length = strlen($password);

    if($password_length < 8){
        $error[] = "Password must be at least 8 characters.";
    } else if($password_length > 72) {
        $error[] = "Password must be 72 characters or fewer.";
    } else if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)){
        $error[] = "Password must include at least 1 number and 1 letter";
    }


    if($password !== $confirm_password){
        $error[] = "Password do not match.";
    }

    if(empty($error)) {
        $stmt = $pdo -> prepare("SELECT user_id FROM users WHERE email = ? ");
        $stmt -> execute([$email]);
        if($stmt -> fetch()){
            $error[] = "Email Already registered!";
        }
    }

    if(empty($error)) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo -> prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt -> execute([$name, $email, $hash]);

            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            if ($e -> getCode() === '23000'){
                $error[] = "Email already registered";
            } else {
                error_log('Signup fail: ' . $e -> getMessage());
                $error[] = "Something wrong please try again.";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F7F7F4">
    <title>Recallio | Create account</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-[#F7F7F4] text-slate-900">
    <main class="flex flex-1 flex-col items-center justify-center px-4 py-4">
        <div class="my-auto w-full max-w-[340px]">
            <p class="flex items-center justify-center gap-2 text-2xl font-bold tracking-tight text-[#123B35]">
                <span class="grid size-8 place-items-center rounded-lg bg-[#123B35] text-sm font-black text-[#D6F36A]" aria-hidden="true">R</span>
                Recallio
            </p>
            <h1 class="mt-4 text-center text-2xl font-semibold text-[#123B35]">Create your account</h1>
            <?php if (!empty($error)): ?>
                <div class="mt-4 rounded-lg bg-red-50 p-3 test-sm text-red-700">
                    <?php foreach ($error as $message): ?>
                        <p><?= htmlspecialchars($message) ?></p>
                    <?php endforeach; ?>    
                </div>
            <?php endif; ?>
            <form class="mt-6 space-y-4" action="signup.php" method="post">
                <div>
                    <label for="name" class="block text-sm font-semibold">Name</label>
                    <input id="name" name="name" type="text" required autocomplete="name" placeholder="Your name"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" placeholder="you@example.com"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Create a password"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                 <div>
                    <label for="confirm-password" class="block text-sm font-semibold">Confirm Password</label>
                    <input id="confirm-password" name="confirm-password" type="password" required autocomplete="new-password" placeholder="Confirm Password"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#123B35] py-2.5 text-sm font-semibold text-white transition hover:bg-[#1A5148] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">
                    Create account
                </button>
            </form>

            <div class="my-6 flex items-center gap-4 text-sm">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span class="text-slate-500">or</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <button type="button" class="relative flex min-h-10 w-full items-center justify-center overflow-hidden rounded-md border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">
                <span class="flex items-center justify-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="size-[18px] shrink-0" aria-hidden="true">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                        <path fill="none" d="M0 0h48v48H0z"></path>
                    </svg>
                    <span>Sign up with Google</span>
                </span>
            </button>

            <p class="mt-6 text-center text-sm text-slate-700">
                Already have an account?
                <a href="login.php" class="font-semibold text-[#123B35] underline decoration-[#123B35]/30 underline-offset-4 hover:decoration-[#123B35]">Sign in</a>
            </p>
        </div>
    </main>
</body>
</html>
