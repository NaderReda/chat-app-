const searchBar = document.querySelector(".search input"),
      searchBtn = document.querySelector(".search button"),
      usersList = document.querySelector(".users-list");

searchBtn.onclick = () => {
  searchBar.classList.toggle("active");
  searchBar.focus();
  searchBtn.classList.toggle("active");
  searchBar.value = "";
};

searchBar.onkeyup = () => {
  let searchTerm = searchBar.value;
  if (searchTerm != "") {
    searchBar.classList.add("active");
  } else {
    searchBar.classList.remove("active");
  }
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "php/search.php", true);
  xhr.onload = () => {
    if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
      usersList.innerHTML = xhr.response;
    }
  };
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhr.send("searchTerm=" + searchTerm);
};

// 🔄 تحديث قائمة المستخدمين كل نصف ثانية
setInterval(() => {
  let xhr = new XMLHttpRequest();
  xhr.open("GET", "php/users.php", true);
  xhr.onload = () => {
    if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
      if (!searchBar.classList.contains("active")) { 
        // فقط إذا المستخدم مش بيبحث
        usersList.innerHTML = xhr.response;
      }
    }
  };
  xhr.send();
}, 500);
