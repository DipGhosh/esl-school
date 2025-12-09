<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School</title>
    <!-- Blade file layout (head section) -->
     <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet"> 
<link href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css" rel="stylesheet"> 

<link href="../css/style.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>

    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <div id="app"></div>
</body>

<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="../js/custom.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script> 
<script>
    $('#banner-slider').owlCarousel({
      loop:true,
      margin:20,
      nav:true,
      dots:true,
      touchDrag  : true,
      mouseDrag  : true,
      navText: ["<i class='ri-arrow-left-line'></i>","<i class='ri-arrow-right-line'></i>"],
      responsive:{
        0:{
            items:1
        },
        768:{
            items:1
        },
        992:{
            items:2
        }
      }
  })
</script>
</html>