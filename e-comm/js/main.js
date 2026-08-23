$(document).ready(function (e) {


//   $("#personal").on("click", function (e) {
//     $.ajax({
//       url: "./pages/personal.html",
//       type: "POST",
//       success: function (data) {
//         $("#showbtndata").html(data);
//       },
//     });
//   });


//go to home page with Ajax ....
  //   $("#home_page").on("click", function (e) {
  //   $.ajax({
  //     url: "home.php",
  //     type: "POST",
  //     success: function (data) {
  //       $("#content").html(data);
  //     },
  //   });
  // });

   $("#history").on("click", function (e) {
    $.ajax({
      url: "./pages/history.html",
      type: "POST",
      success: function (data) {
        $("#showbtndata").html(data);
      },
    });
  });
//end home page...............

  $("#men_page").on("click", function (e) {
    $.ajax({
      url: "men_page.php",
      type: "POST",
      success: function (data) {
        $("#content").html(data);
      },
    });
  });

  $("#women_page").on("click", function (e) {
    $.ajax({
      url: "women_page.php",
      type: "POST",
      success: function (data) {
        $("#content").html(data);
      },
    });
  });
  $("#help_page").on("click", function (e) {
    $.ajax({
      url: "help_page.php",
      type: "POST",
      success: function (data) {
        $("#content").html(data);
      },
    });
  });
  $("#food_page").on("click", function (e) {
    $.ajax({
      url: "food_page.php",
      type: "POST",
      success: function (data) {
        $("#content").html(data);
      },
    });
  });
  $("#account_page").on("click", function (e) {
    $.ajax({
      url: "account.html",
      type: "POST",
      success: function (data) {
        $("#content").html(data);
      },
    });
  });
  
  


});
function sm() {
  $.ajax({
    url: "personal.php",
    type: "POST",
    success: function (data) {
      $("#showbtndata").html(data);
    },
  });
}

function history(){
 $.ajax({
    url: "./pages/history.html",
    type: "POST",
    success: function (data) {
      $("#showbtndata").html(data);
    },
  });   
}