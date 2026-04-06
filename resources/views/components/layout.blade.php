<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>layouts</title>
    @vite(['resources/css/app.css'])
</head>
<body class="m-5">
    <header class="text-gray-600 body-font">
  <div class="m-4">
    <div class="flex justify-between items-center">
        <a class="flex title-font font-medium items-center text-gray-900 mb-4 md:mb-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-10 h-10 text-white p-2 bg-indigo-500 rounded-full" viewBox="0 0 24 24">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
            </svg>
            <span class="ml-3 text-xl">shishir</span>
        </a>
        <i class="ri-menu-line md:hidden"></i>
        <nav class="hidden md:flex gap-6 ">
            <a class="" href="/">home</a>
            <a href="/about">about</a>
            <a href="/contact">contact</a>
        </nav>
        
    </div>
  </div>
</header>

    {{ $slot }}

</body>
</html>