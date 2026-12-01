<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100">
    <div class="w-full max-w-md rounded-xl bg-white p-8 text-center shadow">
        <h1 class="mb-4 text-2xl font-bold">Verify your email</h1>
        <p class="mb-6 text-sm text-slate-600">Please verify your email address before continuing.</p>
        <form action="{{ route('verification.send') }}" method="POST">
            @csrf
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 font-semibold text-white">
                Resend verification email
            </button>
        </form>
    </div>
</body>
</html>
