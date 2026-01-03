<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us Message</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="max-w-xl mx-auto mt-10 bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-blue-600 text-white px-6 py-4">
            <h1 class="text-2xl font-bold">New Contact Message</h1>
        </div>
        <div class="p-6 space-y-4">
            <p class="text-gray-700"><span class="font-semibold">Name:</span> {{ $data['name'] ?? 'N/A' }}</p>
            <p class="text-gray-700"><span class="font-semibold">Email:</span> {{ $data['email'] ?? 'N/A' }}</p>
            <p class="text-gray-700"><span class="font-semibold">Phone:</span> {{ $data['phone'] ?? 'N/A' }}</p>
            <div class="text-gray-700">
                <span class="font-semibold">Message:</span>
                <p class="mt-2 p-4 bg-gray-100 rounded-lg">{{ $data['message'] ?? 'No message provided.' }}</p>
            </div>
        </div>
        <div class="bg-gray-50 px-6 py-4 text-sm text-gray-500">
            This email was sent via your website Contact Us form.
        </div>
    </div>

</body>

</html>
