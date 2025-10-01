<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Tax Portal</title>
    @livewireStyles
</head>
<body>

    <div class="container">
        {{-- Yahan component ka content inject hoga --}}
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
 