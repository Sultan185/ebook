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

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#0ed3cf">

    <style>
        .pt-12 {
            padding-top: 3rem !important;
        }

        .pb-4 {
            padding-bottom: 1rem !important;
        }

        .pb-6 {
            padding-bottom: 1.5rem !important;
        }

        .pt-8 {
            padding-top: 2rem !important;
        }

        .w-20 {
            width: 5rem !important;
        }

        .h-20 {
            height: 5rem !important;
        }

        .w-100 {
            width: 100% !important;
        }

        .h-full {
            height: 100% !important;
        }

        .mt-4 {
            margin-top: 1rem !important;
        }

        .mt-2 {
            margin-top: 0.5rem !important;
        }

        .w-50 {
            width: 50% !important;
        }

        .shadow {
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1) !important;
        }
    </style>

</head>

<body>

    <div class="container-xl py-16 px-4">
        <div class="row justify-content-between pt-12">
            <div class="col-lg-5">
                <h1 class="text-xl lg:text-4xl font-bold leading-9 text-gray-800 dark:text-white pb-4">About Us</h1>
                <div>
                    <p class="font-normal text-base leading-6 text-gray-600 dark:text-white">It is a long established fact
                        that a reader will be distracted by the readable content of a page when looking at its layout. The
                        point of using Lorem Ipsum.In the first place we have granted to God, and by this our present
                        charter confirmed for us and our heirs forever that the English Church shall be free, and shall
                        have her rights entire, and her liberties inviolate; and we will that it be thus observed; which is
                        apparent from</p>
                </div>
            </div>
            <div class="col-lg-5">
                <img class="w-100 h-full" src="https://i.ibb.co/FhgPJt8/Rectangle-116.png" alt="A group of People" />
            </div>
        </div>

        <div class="row justify-content-between gap-4 pt-12">
            <div class="col-lg-5">
                <h1 class="text-xl lg:text-4xl font-bold leading-9 text-gray-800 dark:text-white pb-4">Our Story</h1>
                <p class="font-normal text-base leading-6 text-gray-600 dark:text-white">It is a long established fact
                    that
                    a reader will be distracted by the readable content of a page when looking at its layout. The point of
                    using Lorem Ipsum.In the first place we have granted to God, and by this our present charter confirmed
                    for us and our heirs forever that the English Church shall be free, and shall have her rights entire,
                    and her liberties inviolate; and we will that it be thus observed; which is apparent from</p>
            </div>
            <div class="col-lg-5 shadow rounded py-4 px-6" style="width: 780px;">
                <div class="row justify-content-between">
                    <div class="col-md-3 p-4 pb-6">
                        <img src="https://i.ibb.co/FYTKDG6/Rectangle-118-2.png" alt="Alexa featured Image"
                            class="w-100 h-auto">
                        <p class="font-medium text-xl leading-5 text-gray-800 dark:text-white mt-2 text-center">Alexa</p>
                    </div>
                    <div class="col-md-3 p-4 pb-6">
                        <img src="https://i.ibb.co/FYTKDG6/Rectangle-118-2.png" alt="Alexa featured Image"
                            class="w-100 h-auto">
                        <p class="font-medium text-xl leading-5 text-gray-800 dark:text-white mt-2 text-center">Alexa</p>
                    </div>
                    <div class="col-md-3 p-4 pb-6">
                        <img src="https://i.ibb.co/fGmxhVy/Rectangle-119.png" alt="Olivia featured Image"
                            class="w-100 h-auto">
                        <p class="font-medium text-xl leading-5 text-gray-800 dark:text-white mt-2 text-center">Liam</p>
                    </div>
                    <div class="col-md-3 p-4 pb-6">
                        <img src="https://i.ibb.co/Pc6XVVC/Rectangle-120.png" alt="Liam featured Image"
                            class="w-100 h-auto">
                        <p class="font-medium text-xl leading-5 text-gray-800 dark
                        :text-white mt-2 text-center">Elijah</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
