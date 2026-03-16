const burger = document.querySelector(".burger");
const menu = document.querySelector(".menu");

burger.addEventListener("click", function() {
  menu.classList.toggle("show");
});

const form = document.getElementById("form");

if(form){
  form.addEventListener("submit", function(e){
    const email = document.getElementById("email").value;

    if(email.indexOf("@") === -1){
      alert("Email invalide");
      e.preventDefault();
    }
  });
}