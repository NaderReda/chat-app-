const pswrdfield =document.querySelector(".form input[type='password']"),
toggleIcon = document.querySelector(".form .field i");

toggleIcon.onclick = ()=>{
    if(pswrdfield.type === "password")
    {
        pswrdfield.type = "text";
        toggleIcon.classList.add("active");
    }
    else{
        pswrdfield.type = "password";
        toggleIcon.classList.remove("active");
    }
}