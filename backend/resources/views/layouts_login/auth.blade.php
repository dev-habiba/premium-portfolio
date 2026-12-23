<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Login</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/uh-favicon.png') }}">
 
    @routes <!-- Ziggy routes JS inject -->

    @vite('Modules/Authentication/resources/assets/js/app.js') {{-- Vue/Inertia JS --}}
    
    @inertiaHead
</head>

<body class="login_body">
   
    @inertia
        
</body>
</html>