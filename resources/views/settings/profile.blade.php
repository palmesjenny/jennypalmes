<!DOCTYPE html>
<html lang="en">
<head>
    <title>Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="mx-auto max-w-xl rounded bg-white p-6 shadow">
        <h1 class="mb-6 text-2xl font-bold">Profile</h1>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium">Name</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input name="email" type="email" value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Save changes</button>
        </form>

        <form action="{{ route('profile.destroy') }}" method="POST" class="mt-8 border-t pt-6">
            @csrf
            @method('DELETE')
            <label class="block text-sm font-medium">Current password</label>
            <input name="password" type="password" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            <button type="submit" class="mt-4 rounded bg-red-600 px-4 py-2 text-white">Delete account</button>
        </form>
    </div>
</body>
</html>
