
const toggle = document.querySelector(".toggle");
const sidebar = document.querySelector("nav");
const dropdown = document.querySelector(".dropdown");
const page = document.querySelector(".page");
const menu2 = document.getElementById("menu2");

toggle.addEventListener("click", function() {
    sidebar.classList.toggle("close");
    page.classList.toggle("close");
});


function togglePage(tabId) {
  var s_page = document.querySelectorAll('.s_page');
  s_page.forEach(function(s_page) {
    s_page.style.display = 'none';
  });
  page.style.display = 'none';
  menu2.style.display = 'block';
  document.getElementById(tabId).style.display = 'block';

}






