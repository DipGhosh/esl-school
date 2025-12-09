
// AOS.init({
//   duration: 800,
//   once: true
// });
// Splitting();


// AOS.init({
//   disable: function() {
//     var maxWidth = 767;
//     return window.innerWidth < maxWidth;
//   }
// });



// Menu
$('#slidemenu').on('show.bs.collapse','.collapse', function() {
    $('#slidemenu').find('.sub-menu.show').collapse('hide');
});

$('#hummenu').click(function(){
    $('#slidemenu').addClass('menu-open');
    $('.slidemenu-overlay').addClass('open');
});

$('#closemenu').click(function(){
    $('#slidemenu').removeClass('menu-open');
    $('.slidemenu-overlay').removeClass('open');
});
$('.slidemenu-overlay').click(function(){
    $('#slidemenu').removeClass('menu-open');
    $(this).removeClass('open');
});

// header scroll to fixed

var prevScrollpos = window.pageYOffset;
var navHeight = $('.navigation').height();

$(window).scroll(function() {    
  var scroll = $(window).scrollTop();
   //>=, not <=
  if (scroll >= navHeight+30) {  
      $(".navigation").addClass("scrollUp");
  } else {
     $(".navigation").removeClass("scrollUp");
  }
});

window.onscroll = function() {
var currentScrollPos = window.pageYOffset;
  if (prevScrollpos > currentScrollPos) {
    document.getElementById("navigation").style.top = "0";
  } else {
    document.getElementById("navigation").style.top =  - navHeight + "px";
  }
  prevScrollpos = currentScrollPos;
}

// Navigation End



// const $dropdown = $(".dropdown");
// const $dropdownToggle = $(".dropdown-toggle");
// const $dropdownMenu = $(".dropdown-menu");
// const showClass = "show";

// $(window).on("load resize", function() {
//   if (this.matchMedia("(min-width: 768px)").matches) {
//     $dropdown.hover(
//       function() {
//         const $this = $(this);
//         $this.addClass(showClass);
//         $this.find($dropdownToggle).attr("aria-expanded", "true");
//         $this.find($dropdownMenu).addClass(showClass);
//       },
//       function() {
//         const $this = $(this);
//         $this.removeClass(showClass);
//         $this.find($dropdownToggle).attr("aria-expanded", "false");
//         $this.find($dropdownMenu).removeClass(showClass);
//       }
//     );
//   } else {
//     $dropdown.off("mouseenter mouseleave");
//   }
// });

$(document).ready(function(){
  $('.dropdown-toggle').on('click', function(){
      $('.dropdown-menu').toggleClass('dropdown-open');
  });
});

var owl = $('.seller-slider');
  owl.owlCarousel({
  autoPlay: 1000, // Set AutoPlay to 3 seconds
  center:true,
  margin:30,
  items:4,
  nav:true,  
  dots:false, 
  loop:true,
  autoplay:true,
  smartSpeed:1500,
  autoplayTimeout:3000,
  // navText : ["<img src='images/left-arrow.svg'>","<img src='images/right-arrow.svg'>"],
  autoplayHoverPause:true,
  responsive:{
    0:{
      items:1,
      nav:false,  
      dots:true, 
    },
    600:{
      items:1,
      nav:false,  
      dots:true, 
    },
    768:{
      items:3,
      nav:false,  
      dots:true, 
    },
    1000:{
      items:3,
      nav:true,  
      dots:false, 
    }
  }
  
});



var mySwiper = new Swiper('.swiper-container', {
  freeMode: true,
  slidesPerView: 'auto',
  spaceBetween: 30,
  items:2.5,
  // Navigation arrows
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  loop: true,
  autoplay: {
    delay: 3000,
    disableOnInteraction: true,
  },
  // scrollbar
  scrollbar: {
    el: '.js-swiper-scrollbar',
    draggable: true,
    snapOnRelease: false
  },
});




/* accordion JS*/
$('.faq-accordion-title').click(function() {
    $(this).parent().siblings(".faq-accordion-item").find(".faq-accordion-title").removeClass("active");
    $(this).parent().siblings(".faq-accordion-item").find(".faq-accordion-content").slideUp(250);
    $(this).toggleClass('active');
    $(this).next().slideToggle(250);
});


// Search JS //
jQuery(".search-link").click(function(){
  jQuery(".search-box").addClass("show");   
});

jQuery(".search-box .close").click(function(){
  jQuery(".search-box").removeClass("show");    
});


