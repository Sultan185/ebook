<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-aa+Gd6wAWg9rnGfA3/5z5tA2oE0zySS1xqK1FRh/Z11RcXxBw1wl81+0zJ+uSWPkgOw1YYK7r1Ufl4OnjCJx8g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Almarai">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap-responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .bg-gradient-to-b {
            background: linear-gradient(to bottom, #6f42c1, #6610f2);
        }

        .form-container {
            max-width: 768px;
            margin: auto;
            background-color: white;
            border-radius: 10px;
            padding: 64px;
            margin-top: 50px;
        }

        .form-container h2 {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 32px;
        }

        .form-container input[type="text"],
        .form-container input[type="email"] {
            width: calc(50% - 10px);
            margin-right: 20px;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 16px;
        }

        .form-container textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 16px;
        }

        .form-container button {
            width: 200px;
            background-color: #5135d1;
            color: white;
            font-size: 16px;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #6610f2;
        }

        .navbar {
            background-color: #5135d1;
        }

        .navbar-brand {
            color: #fff;
            
        }
        .navbar-brand:hover{
             color: #fff;

        }
        
        .navbar-nav {
            margin: 0 auto;
        }

        .nav-item {
            margin: 0 10px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="/">Home</a>
       
    </nav>
    {{-- <div class="bg-gradient-to-b from-purple-600 to-indigo-700 h-96 w-full"></div> --}}
    <div class="container">
        <div class="form-container"
            style="max-width:1040px; border: 1px solid white; padding: 20px; box-shadow: 0px 4px 12px #5135d1;">
            <h2 class="text-center">Let’s chat and get a quote!</h2>
            <form action="{{ route('StoreContact_us') }}" method="post">
                @csrf
                @method('POST')
                <div class="form-row">
                    <div class="col-md-6">
                        <label for="name" class="font-weight-bold">Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            style=" width: 100%;height: 40px;font-size: 16px;" required>
                    </div>
                    <div class="col-md-6">
                        <label for ="email" class="font-weight-bold">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control"
                            style=" width: 100%;height: 40px;font-size: 16px;" required>
                    </div>
                </div>
                <div class="form-group mt-4">
                    <label for="message"class="font-weight-bold">Message</label>
                    <textarea name="message" id="message" rows="6" class="form-control" required></textarea>
                </div>
                <p class="text-xs text-gray-600 mt-4 text-center">By clicking submit you agree to our terms of service,
                    privacy
                    policy and how we use data as stated</p>
                <div class="d-flex justify-content-center align-items-center"style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">SUBMIT</button>
                </div>

            </form>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
