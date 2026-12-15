const form = document.getElementById("regForm");
form.addEventListener("submit", function(event){
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value;
  const genderEl = document.querySelector('input[name="gender"]:checked');
  const gender = genderEl? genderEl.value:"";
  const course = document.getElementById("course").value;
  const message = document.getElementById("message");


  message.textContent = "";

  if (name==="" || email==="" || password==="" || gender==="" || course===""){
    event.preventDefault();
    message.textContent = "Please fill all the details"
    return;
  } else if(!email.includes("@") || !email.includes(".")){
    event.preventDefault();
    message.textContent ="Enter a valid email"
    return;
  }else if (password.length < 8){
    event.preventDefault();
    message.textContent ="Password must be at least eight characters long"
    return;
  }else{
    message.textContent = "Registration is successfull for "+ name
  message.style.color ="green"

  }

});


