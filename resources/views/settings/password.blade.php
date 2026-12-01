<!DOCTYPE html>
<html lang="en">
<head>
    <title>Change Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="mx-auto max-w-xl rounded bg-white p-6 shadow">
        <h1 class="mb-6 text-2xl font-bold">Update Password</h1>
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium">Current password</label>
                <input name="current_password" type="password" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">New password</label>
                <input name="password" type="password" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Confirm password</label>
                <input name="password_confirmation" type="password" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Update password</button>
        </form>
    </div>
</body>
</html>
