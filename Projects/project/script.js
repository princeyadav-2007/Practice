let open = false;

$("#menuBtn").click(function() {

  if (!open) {

    $("#sidebar").animate({
      left: "0px"
    }, 400);

  } else {

    let sidebarWidth = $("#sidebar").outerWidth();

    $("#sidebar").animate({
      left: -sidebarWidth
    }, 400);

  }

  open = !open;
});


$(".sidebar-section a , .navbar-items li a").click(function() {

  $(".sidebar-section a , .dropdown-items a , .navbar-items li a").removeClass("active");

  $(this).addClass("active");

});
$("#mobileNavBtn").click(function() {
  $("#mobileMenu").slideToggle(300);
});


const viewallbtn = document.getElementById("viewallbtn");
const categorygrid = document.getElementById("categorygrid");
viewallbtn.addEventListener("click", function() {
  categorygrid.classList.toggle("show-all");
  if (categorygrid.classList.contains("show-all")) {
    viewallbtn.textContent = "View Less Categories";

  } else {
    viewallbtn.textContent = " View all Categories"
  }
});

function openwishlist() {
  document.getElementById("wishlistpopup").style.display = "flex";
}

function closewishlist() {
  document.getElementById("wishlistpopup").style.display = "none";
}

document.querySelector(".footer-bottom button").addEventListener("click", function() {

  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });

});