<?php
require_once __DIR__ . '/../config.php';
session_start();

$error = [];
$email = '';

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ''));
    $password = $_POST["password"] ?? '';

    if($email === '' || $password === ''){
        $error[] = "Email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Please enter a valid email address.";
    }

    if(empty($error)){

    $sql = 'SELECT user_id, name, email, password_hash FROM users where email = :email LIMIT 1';

    $stmt = $pdo -> prepare($sql);
    $stmt -> execute(['email' => $email]);

    $user = $stmt -> fetch(PDO::FETCH_ASSOC);

    if(!$user || !password_verify($password, $user['password_hash'])){
        $error[] = 'Invalid email or password.';
    }
 }

 if(empty($error)){

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['logged_in'] = true;

    header('Location: dashboard.php');
    exit;
 }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recallio | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-[#F7F7F4] text-slate-900">

    <main class="flex flex-1 flex-col items-center px-4 pt-12">
        <div class="w-full max-w-[340px]">

            <p class="flex items-center justify-center gap-2 text-2xl font-bold tracking-tight text-[#123B35]"><span class="grid size-8 place-items-center rounded-lg bg-[#123B35] text-sm font-black text-[#D6F36A]" aria-hidden="true">R</span>Recallio</p>
            <h1 class="mt-4 text-center text-2xl font-semibold text-[#123B35]">Sign in</h1>

            <?php if (!empty($error)): ?>
                <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                    <?php foreach ($error as $message): ?>
                        <p><?= htmlspecialchars($message) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="mt-6 space-y-4">
                <div>
                    <label for="email" class="block text-sm font-semibold">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" value="<?= htmlspecialchars($email) ?>"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400
                                  focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-sm font-semibold">Password</label>
                        <a href="#" class="text-sm font-medium text-[#123B35] underline decoration-[#123B35]/30 underline-offset-4 hover:decoration-[#123B35]">Forgot password?</a>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400
                                  focus:border-[#123B35] focus:ring-4 focus:ring-[#123B35]/10">
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-[#123B35] py-2.5 text-sm font-semibold text-white transition hover:bg-[#1A5148] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">
                    Sign in
                </button>
            </form>

            <div class="my-6 flex items-center gap-4 text-sm text-[#9198a1]">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span class="text-slate-500">or</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <div>
                <button type="button" class="gsi-material-button relative flex min-h-10 w-full items-center justify-center overflow-hidden rounded-md border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B35]">
                    <div class="gsi-material-button-state pointer-events-none absolute inset-0"></div>
                    <div class="gsi-material-button-content-wrapper relative flex items-center justify-center gap-3">
                        <div class="gsi-material-button-icon size-[18px] shrink-0">
                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" xmlns:xlink="http://www.w3.org/1999/xlink" class="block size-full" aria-hidden="true">
                                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                                <path fill="none" d="M0 0h48v48H0z"></path>
                            </svg>
                        </div>
                        <span class="gsi-material-button-contents">Sign in with Google</span>
                        <span class="sr-only">Sign in with Google</span>
                    </div>
                </button>
            </div>

            <p class="mt-6 text-center text-sm">
                New to Recallio?
                <a href="signup.php" class="font-semibold text-[#123B35] underline decoration-[#123B35]/30 underline-offset-4 hover:decoration-[#123B35]">Create an account</a>
            </p>
        </div>
    </main>

</body>
</html>
