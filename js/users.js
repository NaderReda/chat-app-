
const searchBar = document.querySelector(".search input"),
      searchIcon = document.querySelector(".search button"),
      userList = document.querySelector(".users-list");

// عند الضغط على أيقونة البحث
searchIcon.onclick = () => {
    searchBar.classList.toggle("show");
    searchBar.focus();

    // عند إغلاق البحث، نحذف القيمة
    if(!searchBar.classList.contains("show")){
        searchBar.value = "";
        searchBar.classList.remove("active");
    }
}

// عند الكتابة في مربع البحث
searchBar.onkeyup = () => {
    let searchTerm = searchBar.value.trim();

    if(searchTerm != ""){
        searchBar.classList.add("active");
    } else {
        searchBar.classList.remove("active");
    }

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "php/search.php", true);
    xhr.onload = () => {
        if(xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200){
            let data = xhr.response;
            userList.innerHTML = data; // الاسم الصحيح للعنصر
        }
    }
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("searchTerm=" + encodeURIComponent(searchTerm));
}

setInterval(() => {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "php/users.php", true);
    xhr.onload = ()=> {
        if(xhr.readyState === XMLHttpRequest.DONE){
            if(xhr.status === 200){
                let data = xhr.response;
                if(!searchBar.classList.contains("active")){
                    userList.innerHTML = data;
                }
            }
        }

    }
    xhr.send()
}, 500);

